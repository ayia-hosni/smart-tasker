<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Domain\Entity\Notification;
use App\Domain\Interface\NotifierInterface;
use App\Infrastructure\Persistence\Doctrine\Repository\DoctrineNotificationRepository;

/**
 * SRP: Responsible only for orchestrating dispatch to all registered notifiers.
 * DIP: Iterates over NotifierInterface[] — never knows about concrete Email/SMS classes.
 * ISP: Each notifier is a small, targeted NotifierInterface implementation.
 *
 * Services are tagged `app.notifier` in services.yaml and injected as iterable.
 */
final class NotificationService
{
    /**
     * @param iterable<NotifierInterface> $notifiers Tagged Iterable from DI container
     */
    public function __construct(
        private readonly iterable $notifiers,
        private readonly DoctrineNotificationRepository $notificationRepository,
    ) {}

    public function notify(Notification $notification): void
    {
        $this->notificationRepository->save($notification);

        foreach ($this->notifiers as $notifier) {
            if ($notifier->supports($notification->getChannel())) {
                $notifier->send($notification);
            }
        }
    }
}
