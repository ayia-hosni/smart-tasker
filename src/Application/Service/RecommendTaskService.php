<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\DTO\Response\UserResponse;
use App\Domain\Entity\Task;
use App\Domain\Exception\TaskNotFoundException;
use App\Domain\Interface\TaskRecommenderInterface;
use App\Domain\Repository\TaskRepositoryInterface;
use Symfony\Component\Uid\Uuid;

/**
 * SRP: Solely responsible for the recommendation use case.
 * DIP: Depends on TaskRecommenderInterface (abstractions), not concretions.
 * OCP: Swap or extend recommenders without touching this service.
 * LSP: Any implementation of TaskRecommenderInterface works here.
 */
final class RecommendTaskService
{
    public function __construct(
        private readonly TaskRecommenderInterface $recommender,
        private readonly TaskRepositoryInterface $tasks,
    ) {}

    public function recommendFor(string $taskId): ?UserResponse
    {
        $task = $this->tasks->findById(Uuid::fromString($taskId))
            ?? throw new TaskNotFoundException($taskId);

        $user = $this->recommender->recommendFor($task);

        return $user ? UserResponse::fromEntity($user) : null;
    }

    public function recommendForTask(Task $task): ?UserResponse
    {
        $user = $this->recommender->recommendFor($task);

        return $user ? UserResponse::fromEntity($user) : null;
    }
}
