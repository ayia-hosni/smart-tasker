<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\ActivityLog;
use App\Domain\Interface\ActivityLoggerInterface;

/**
 * SRP: Adapter between the application layer and any ActivityLoggerInterface implementation.
 * DIP: Depends on the interface, not a concrete adapter.
 */
final class ActivityLoggerService
{
    public function __construct(
        private readonly ActivityLoggerInterface $logger,
    ) {}

    public function log(ActivityLog $log): void
    {
        $this->logger->log($log);
    }
}
