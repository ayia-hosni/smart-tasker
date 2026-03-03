<?php

declare(strict_types=1);

namespace App\Domain\Interface;

use App\Domain\Entity\ActivityLog;

/**
 * ISP: minimal interface for activity logging.
 * Decouples domain from Monolog/PSR-3 infrastructure.
 */
interface ActivityLoggerInterface
{
    public function log(ActivityLog $log): void;
}
