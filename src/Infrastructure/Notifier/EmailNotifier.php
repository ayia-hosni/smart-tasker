<?php

declare(strict_types=1);

namespace App\Infrastructure\Notifier;

use App\Domain\Entity\Notification;
use App\Domain\Interface\NotifierInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

/**
 * ISP: narrow implementation of NotifierInterface for email channel.
 */
final class EmailNotifier implements NotifierInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly string $fromAddress,
    ) {}

    public function send(Notification $notification): void
    {
        $email = (new Email())
            ->from($this->fromAddress)
            ->to($notification->getRecipient()->getEmail())
            ->subject('[SmartTasker] ' . mb_substr($notification->getMessage(), 0, 80))
            ->text($notification->getMessage())
            ->html(sprintf(
                '<p>Hello <strong>%s</strong>,</p><p>%s</p><hr><p><em>SmartTasker Notifications</em></p>',
                htmlspecialchars($notification->getRecipient()->getName()),
                htmlspecialchars($notification->getMessage()),
            ));

        $this->mailer->send($email);
    }

    public function supports(string $channel): bool
    {
        return $channel === 'email';
    }
}
