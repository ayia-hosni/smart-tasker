<?php

declare(strict_types=1);

namespace App\Domain\Interface;

use App\Domain\Entity\Notification;

/**
 * ISP: narrow interface for sending a single notification.
 * Implementations: EmailNotifier, InAppNotifier, SmsNotifier.
 */
interface NotifierInterface
{
    public function send(Notification $notification): void;

    public function supports(string $channel): bool;
}
