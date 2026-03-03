<?php

declare(strict_types=1);

namespace App\Infrastructure\Notifier;

use App\Domain\Entity\Notification;
use App\Domain\Interface\NotifierInterface;
use Psr\Log\LoggerInterface;

/**
 * ISP: in-app channel notifier — logs as a stand-in for real-time push.
 * In production this would push via WebSocket / SSE.
 */
final class InAppNotifier implements NotifierInterface
{
    public function __construct(
        private readonly LoggerInterface $logger,
    ) {}

    public function send(Notification $notification): void
    {
        // In a real system this would push to a WebSocket hub.
        // For now we log at INFO level to simulate delivery.
        $this->logger->info('[InApp] Notification delivered', [
            'recipient' => $notification->getRecipient()->getEmail(),
            'message'   => $notification->getMessage(),
            'channel'   => $notification->getChannel(),
        ]);
    }

    public function supports(string $channel): bool
    {
        return $channel === 'in_app';
    }
}
