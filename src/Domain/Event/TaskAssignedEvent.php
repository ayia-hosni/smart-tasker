<?php

declare(strict_types=1);

namespace App\Domain\Event;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;

/**
 * Dispatched when a task is assigned to a user.
 * Consumed asynchronously by Symfony Messenger.
 */
final readonly class TaskAssignedEvent
{
    public function __construct(
        public readonly string $taskId,
        public readonly string $taskTitle,
        public readonly string $assigneeId,
        public readonly string $assigneeEmail,
        public readonly string $assigneeName,
        public readonly \DateTimeImmutable $assignedAt,
    ) {}

    public static function fromEntities(Task $task, User $user): self
    {
        return new self(
            taskId:        (string) $task->getId(),
            taskTitle:     $task->getTitle(),
            assigneeId:    (string) $user->getId(),
            assigneeEmail: $user->getEmail(),
            assigneeName:  $user->getName(),
            assignedAt:    new \DateTimeImmutable(),
        );
    }
}
