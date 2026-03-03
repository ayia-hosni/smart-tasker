<?php

declare(strict_types=1);

namespace App\Api\GraphQL\Resolver;

use App\Application\Service\RecommendTaskService;
use App\Application\DTO\Response\TaskResponse;
use App\Application\DTO\Response\UserResponse;
use App\Domain\Exception\TaskNotFoundException;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Uid\Uuid;

/**
 * GraphQL Query resolvers.
 * Each method maps to a GraphQL query field.
 */
final class QueryResolver
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly RecommendTaskService $recommendTaskService,
    ) {}

    /** @return TaskResponse[] */
    public function tasks(): array
    {
        return array_map(
            fn($t) => TaskResponse::fromEntity($t),
            $this->taskRepository->findAll()
        );
    }

    public function task(string $id): ?TaskResponse
    {
        $task = $this->taskRepository->findById(Uuid::fromString($id));
        return $task ? TaskResponse::fromEntity($task) : null;
    }

    /** @return UserResponse[] */
    public function users(): array
    {
        return array_map(
            fn($u) => UserResponse::fromEntity($u),
            $this->userRepository->findAllActive()
        );
    }

    public function user(string $id): ?UserResponse
    {
        $user = $this->userRepository->findById(Uuid::fromString($id));
        return $user ? UserResponse::fromEntity($user) : null;
    }

    public function recommendUser(string $taskId): ?UserResponse
    {
        try {
            return $this->recommendTaskService->recommendFor($taskId);
        } catch (TaskNotFoundException) {
            return null;
        }
    }
}
