<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\DTO\Request\AssignTaskRequest;
use App\Application\DTO\Response\TaskResponse;
use App\Domain\Entity\ActivityLog;
use App\Domain\Event\TaskAssignedEvent;
use App\Domain\Exception\TaskNotFoundException;
use App\Domain\Exception\UserNotFoundException;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;

/**
 * SRP: Responsible solely for the task-assignment use case.
 * DIP: Depends on repository interfaces, not concrete Doctrine classes.
 */
final class AssignTaskService
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly UserRepositoryInterface $userRepository,
        private readonly MessageBusInterface $eventBus,
        private readonly ActivityLoggerService $activityLogger,
    ) {}

    public function assign(string $taskId, AssignTaskRequest $request): TaskResponse
    {
        $task = $this->taskRepository->findById(Uuid::fromString($taskId))
            ?? throw new TaskNotFoundException($taskId);

        $user = $this->userRepository->findById(Uuid::fromString($request->userId))
            ?? throw new UserNotFoundException($request->userId);

        $task->assign($user);
        $this->taskRepository->save($task);

        // Dispatch async event to Messenger
        $event = TaskAssignedEvent::fromEntities($task, $user);
        $this->eventBus->dispatch($event);

        // Log activity
        $this->activityLogger->log(new ActivityLog(
            action:  'task.assigned',
            context: [
                'task_id'   => (string) $task->getId(),
                'task'      => $task->getTitle(),
                'assignee'  => $user->getName(),
                'assignee_id' => (string) $user->getId(),
            ],
            actor: $user,
        ));

        return TaskResponse::fromEntity($task);
    }
}
