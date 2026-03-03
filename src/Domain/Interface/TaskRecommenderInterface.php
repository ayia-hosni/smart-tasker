<?php

declare(strict_types=1);

namespace App\Domain\Interface;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;

/**
 * LSP-compliant contract for task recommendation.
 * Any implementation can be swapped without breaking dependents.
 */
interface TaskRecommenderInterface
{
    /**
     * Recommend the best suited user for the given task.
     * Returns null if no suitable user found.
     */
    public function recommendFor(Task $task): ?User;
}
