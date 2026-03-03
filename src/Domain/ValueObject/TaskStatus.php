<?php

declare(strict_types=1);

namespace App\Domain\ValueObject;

enum TaskStatus: string
{
    case TODO        = 'todo';
    case IN_PROGRESS = 'in_progress';
    case REVIEW      = 'review';
    case DONE        = 'done';

    public function label(): string
    {
        return match($this) {
            self::TODO        => 'To Do',
            self::IN_PROGRESS => 'In Progress',
            self::REVIEW      => 'In Review',
            self::DONE        => 'Done',
        };
    }

    public function isTerminal(): bool
    {
        return $this === self::DONE;
    }

    public function canTransitionTo(self $next): bool
    {
        return match($this) {
            self::TODO        => $next === self::IN_PROGRESS,
            self::IN_PROGRESS => in_array($next, [self::REVIEW, self::DONE], true),
            self::REVIEW      => in_array($next, [self::IN_PROGRESS, self::DONE], true),
            self::DONE        => false,
        };
    }
}
