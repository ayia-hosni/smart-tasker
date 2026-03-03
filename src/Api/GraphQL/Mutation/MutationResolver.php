<?php

declare(strict_types=1);

namespace App\Api\GraphQL\Mutation;

use App\Application\DTO\Request\AssignTaskRequest;
use App\Application\DTO\Request\CreateProjectRequest;
use App\Application\DTO\Request\CreateTaskRequest;
use App\Application\DTO\Request\UpdateTaskStatusRequest;
use App\Application\DTO\Response\ProjectResponse;
use App\Application\DTO\Response\TaskResponse;
use App\Application\Service\AssignTaskService;
use App\Application\Service\CreateProjectService;
use App\Application\Service\CreateTaskService;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Domain\ValueObject\TaskStatus;
use Symfony\Component\Uid\Uuid;

/**
 * GraphQL Mutation resolvers.
 */
final class MutationResolver
{
    public function __construct(
        private readonly CreateTaskService $createTaskService,
        private readonly CreateProjectService $createProjectService,
        private readonly AssignTaskService $assignTaskService,
        private readonly TaskRepositoryInterface $taskRepository,
    ) {}

    public function createTask(
        string $title,
        string $projectId,
        string $priority = 'medium',
        ?string $description = null,
        ?string $dueDate = null,
        array $requiredSkillIds = [],
    ): TaskResponse {
        $request = new CreateTaskRequest(
            title:            $title,
            projectId:        $projectId,
            priority:         $priority,
            description:      $description,
            dueDate:          $dueDate,
            requiredSkillIds: $requiredSkillIds,
        );

        return $this->createTaskService->create($request);
    }

    public function createProject(
        string $name,
        string $ownerId,
        ?string $description = null,
    ): ProjectResponse {
        $request = new CreateProjectRequest(
            name:        $name,
            ownerId:     $ownerId,
            description: $description,
        );

        return $this->createProjectService->create($request);
    }

    public function assignTask(string $taskId, string $userId): TaskResponse
    {
        $request = new AssignTaskRequest(userId: $userId);
        return $this->assignTaskService->assign($taskId, $request);
    }

    public function updateTaskStatus(string $taskId, string $status): TaskResponse
    {
        $task = $this->taskRepository->findById(Uuid::fromString($taskId));

        if ($task === null) {
            throw new \DomainException("Task not found: $taskId");
        }

        $task->transitionTo(TaskStatus::from($status));
        $this->taskRepository->save($task);

        return TaskResponse::fromEntity($task);
    }
}
