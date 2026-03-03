<?php

declare(strict_types=1);

namespace App\Domain\Event;

use App\Domain\Entity\Task;
use App\Domain\ValueObject\TaskStatus;

final readonly class TaskStatusChangedEvent
{
    public function __construct(
        public readonly string $taskId,
        public readonly string $taskTitle,
        public readonly TaskStatus $previousStatus,
        public readonly TaskStatus $newStatus,
        public readonly \DateTimeImmutable $changedAt,
    ) {}

    public static function fromTask(Task $task, TaskStatus $previousStatus): self
    {
        return new self(
            taskId:         (string) $task->getId(),
            taskTitle:      $task->getTitle(),
            previousStatus: $previousStatus,
            newStatus:      $task->getStatus(),
            changedAt:      new \DateTimeImmutable(),
        );
    }
}
