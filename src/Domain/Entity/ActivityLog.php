<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'activity_logs')]
class ActivityLog
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\ManyToOne(targetEntity: User::class)]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?User $actor;

    #[ORM\Column(length: 100)]
    private string $action;

    #[ORM\Column(type: 'json')]
    private array $context;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $occurredAt;

    public function __construct(
        string $action,
        array $context = [],
        ?User $actor = null,
    ) {
        $this->id         = Uuid::v7();
        $this->action     = $action;
        $this->context    = $context;
        $this->actor      = $actor;
        $this->occurredAt = new \DateTimeImmutable();
    }

    public function getId(): Uuid { return $this->id; }
    public function getActor(): ?User { return $this->actor; }
    public function getAction(): string { return $this->action; }
    public function getContext(): array { return $this->context; }
    public function getOccurredAt(): \DateTimeImmutable { return $this->occurredAt; }
}
