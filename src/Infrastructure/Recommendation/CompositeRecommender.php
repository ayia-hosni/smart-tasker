<?php

declare(strict_types=1);

namespace App\Infrastructure\Recommendation;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\Interface\ScoringStrategyInterface;
use App\Domain\Interface\TaskRecommenderInterface;
use App\Domain\Repository\UserRepositoryInterface;

/**
 * OCP: aggregates all tagged ScoringStrategyInterface implementations.
 * LSP: implements TaskRecommenderInterface — can substitute any recommender.
 * DIP: depends on ScoringStrategyInterface[], not concrete strategies.
 *
 * Strategies are injected via `!tagged_iterator app.scoring_strategy` in services.yaml.
 */
final class CompositeRecommender implements TaskRecommenderInterface
{
    /** Weights per strategy name */
    private array $weights = [
        'workload'    => 0.4,
        'skill_match' => 0.6,
    ];

    /**
     * @param iterable<ScoringStrategyInterface> $strategies
     */
    public function __construct(
        private readonly iterable $strategies,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function recommendFor(Task $task): ?User
    {
        $users = $this->userRepository->findAllActive();

        if (empty($users)) {
            return null;
        }

        $scores = [];

        foreach ($users as $user) {
            $totalScore = 0.0;
            $totalWeight = 0.0;

            foreach ($this->strategies as $strategy) {
                $weight      = $this->weights[$strategy->getName()] ?? 1.0;
                $totalScore  += $strategy->score($user, $task) * $weight;
                $totalWeight += $weight;
            }

            $scores[(string) $user->getId()] = [
                'user'  => $user,
                'score' => $totalWeight > 0 ? $totalScore / $totalWeight : 0,
            ];
        }

        if (empty($scores)) {
            return null;
        }

        // Sort descending by score
        uasort($scores, fn($a, $b) => $b['score'] <=> $a['score']);

        $best = reset($scores);

        return $best['score'] > 0 ? $best['user'] : null;
    }
}
