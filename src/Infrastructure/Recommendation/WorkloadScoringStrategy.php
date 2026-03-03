<?php

declare(strict_types=1);

namespace App\Infrastructure\Recommendation;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\Interface\ScoringStrategyInterface;

/**
 * OCP: scores a user based on current active workload.
 * Lower workload → higher score. Does not affect other strategies.
 */
final class WorkloadScoringStrategy implements ScoringStrategyInterface
{
    private const MAX_TASKS = 10; // treat 10+ tasks as 0 score

    public function score(User $user, Task $task): float
    {
        $workload = $user->getActiveWorkload();

        if ($workload >= self::MAX_TASKS) {
            return 0.0;
        }

        // Linear inverse: 0 tasks → 1.0, 9 tasks → 0.1
        return round(1.0 - ($workload / self::MAX_TASKS), 2);
    }

    public function getName(): string
    {
        return 'workload';
    }
}
