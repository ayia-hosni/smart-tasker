<?php

declare(strict_types=1);

namespace App\Domain\Interface;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;

/**
 * OCP: pluggable scoring strategy.
 * Add new strategies without modifying existing ones.
 */
interface ScoringStrategyInterface
{
    /**
     * Score how well a user fits a given task.
     * Higher score = better fit.
     *
     * @return float Score between 0.0 and 1.0
     */
    public function score(User $user, Task $task): float;

    public function getName(): string;
}
