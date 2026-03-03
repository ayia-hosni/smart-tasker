<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'notifications')]
class Notification
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private User $recipient;

    #[ORM\Column(type: 'text')]
    private string $message;

    #[ORM\Column(length: 50)]
    private string $channel; // email | in_app | sms

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $read = false;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    public function __construct(User $recipient, string $message, string $channel = 'in_app')
    {
        $this->id        = Uuid::v7();
        $this->recipient = $recipient;
        $this->message   = $message;
        $this->channel   = $channel;
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): Uuid { return $this->id; }
    public function getRecipient(): User { return $this->recipient; }
    public function getMessage(): string { return $this->message; }
    public function getChannel(): string { return $this->channel; }
    public function isRead(): bool { return $this->read; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function markAsRead(): void { $this->read = true; }
}
