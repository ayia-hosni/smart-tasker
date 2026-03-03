<?php

declare(strict_types=1);

namespace App\Application\DTO\Response;

use App\Domain\Entity\User;

final readonly class UserResponse
{
    public string $id;
    public string $name;
    public string $email;
    public string $role;
    public bool $active;
    public int $activeWorkload;
    public string $createdAt;
    /** @var string[] */
    public array $skills;

    private function __construct(User $user)
    {
        $this->id             = (string) $user->getId();
        $this->name           = $user->getName();
        $this->email          = $user->getEmail();
        $this->role           = $user->getRole();
        $this->active         = $user->isActive();
        $this->activeWorkload = $user->getActiveWorkload();
        $this->createdAt      = $user->getCreatedAt()->format(\DateTimeInterface::ATOM);
        $this->skills         = $user->getSkills()
            ->map(fn($s) => $s->getName())
            ->toArray();
    }

    public static function fromEntity(User $user): self
    {
        return new self($user);
    }
}
