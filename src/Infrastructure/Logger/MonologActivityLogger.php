<?php

declare(strict_types=1);

namespace App\Infrastructure\Logger;

use App\Domain\Entity\ActivityLog;
use App\Domain\Interface\ActivityLoggerInterface;
use App\Infrastructure\Persistence\Doctrine\Repository\DoctrineActivityLogRepository;
use Psr\Log\LoggerInterface;

/**
 * DIP: concrete adapter implementing domain ActivityLoggerInterface.
 * Persists to DB and also writes a structured Monolog line.
 */
final class MonologActivityLogger implements ActivityLoggerInterface
{
    public function __construct(
        private readonly DoctrineActivityLogRepository $repository,
        private readonly LoggerInterface $logger,
    ) {}

    public function log(ActivityLog $log): void
    {
        $this->repository->save($log);

        $this->logger->info('[Activity] ' . $log->getAction(), array_merge(
            $log->getContext(),
            [
                'actor'      => $log->getActor()?->getEmail(),
                'occurred_at' => $log->getOccurredAt()->format(\DateTimeInterface::ATOM),
            ]
        ));
    }
}
