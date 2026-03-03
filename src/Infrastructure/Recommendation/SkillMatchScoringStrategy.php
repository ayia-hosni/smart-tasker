<?php

declare(strict_types=1);

namespace App\Infrastructure\Recommendation;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\Interface\ScoringStrategyInterface;

/**
 * OCP: scores a user based on skill-set overlap with required task skills.
 * New strategy, zero changes to existing code.
 */
final class SkillMatchScoringStrategy implements ScoringStrategyInterface
{
    public function score(User $user, Task $task): float
    {
        $required = $task->getRequiredSkills();

        if ($required->isEmpty()) {
            // No requirements: all users score max
            return 1.0;
        }

        $requiredNames = $required
            ->map(fn($s) => strtolower($s->getName()))
            ->toArray();

        $userSkillNames = $user->getSkills()
            ->map(fn($s) => strtolower($s->getName()))
            ->toArray();

        $matches = count(array_intersect($requiredNames, $userSkillNames));

        return round($matches / count($requiredNames), 2);
    }

    public function getName(): string
    {
        return 'skill_match';
    }
}
