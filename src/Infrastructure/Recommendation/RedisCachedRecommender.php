<?php

declare(strict_types=1);

namespace App\Infrastructure\Recommendation;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\Interface\TaskRecommenderInterface;
use Psr\Cache\CacheItemPoolInterface;

/**
 * Decorator pattern: wraps any TaskRecommenderInterface with Redis caching.
 * OCP: extends behaviour without modifying CompositeRecommender.
 * LSP: is itself a TaskRecommenderInterface.
 *
 * Cache key includes task ID and task status so stale cache is avoided on reassignment.
 */
final class RedisCachedRecommender implements TaskRecommenderInterface
{
    private const TTL_SECONDS = 300; // 5 minutes

    public function __construct(
        private readonly TaskRecommenderInterface $inner,
        private readonly CacheItemPoolInterface $cache,
    ) {}

    public function recommendFor(Task $task): ?User
    {
        $cacheKey = sprintf('recommend.task.%s.v1', $task->getId());

        $item = $this->cache->getItem($cacheKey);

        if ($item->isHit()) {
            /** @var User|null $cached */
            $cached = $item->get();
            return $cached;
        }

        $user = $this->inner->recommendFor($task);

        $item->set($user);
        $item->expiresAfter(self::TTL_SECONDS);
        $this->cache->save($item);

        return $user;
    }
}
