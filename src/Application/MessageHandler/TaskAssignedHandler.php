<?php

declare(strict_types=1);

namespace App\Application\MessageHandler;

use App\Application\Service\NotificationService;
use App\Domain\Entity\Notification;
use App\Domain\Event\TaskAssignedEvent;
use App\Domain\Exception\UserNotFoundException;
use App\Domain\Repository\UserRepositoryInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use Symfony\Component\Uid\Uuid;

/**
 * Async handler for TaskAssignedEvent.
 * Consumed from Redis stream transport by the Messenger worker.
 */
#[AsMessageHandler]
final class TaskAssignedHandler
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly NotificationService $notificationService,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(TaskAssignedEvent $event): void
    {
        $this->logger->info('Processing TaskAssignedEvent', [
            'task_id'    => $event->taskId,
            'assignee'   => $event->assigneeName,
            'assigned_at' => $event->assignedAt->format(\DateTimeInterface::ATOM),
        ]);

        $assignee = $this->userRepository->findById(Uuid::fromString($event->assigneeId));
        if ($assignee === null) {
            $this->logger->warning('TaskAssignedHandler: assignee not found', ['id' => $event->assigneeId]);
            return;
        }

        // Send in-app notification
        $inApp = new Notification(
            recipient: $assignee,
            message:   sprintf('You have been assigned to task: "%s"', $event->taskTitle),
            channel:   'in_app',
        );
        $this->notificationService->notify($inApp);

        // Send email notification
        $email = new Notification(
            recipient: $assignee,
            message:   sprintf('Hello %s, you have been assigned task: "%s"', $event->assigneeName, $event->taskTitle),
            channel:   'email',
        );
        $this->notificationService->notify($email);

        $this->logger->info('TaskAssignedHandler: notifications sent', ['task_id' => $event->taskId]);
    }
}
