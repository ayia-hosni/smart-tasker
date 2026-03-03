<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'users')]
class User
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 255, unique: true)]
    private string $email;

    #[ORM\Column(length: 50, options: ['default' => 'member'])]
    private string $role;

    /** @var Collection<int, Skill> */
    #[ORM\ManyToMany(targetEntity: Skill::class, cascade: ['persist'])]
    #[ORM\JoinTable(name: 'user_skills')]
    private Collection $skills;

    /** @var Collection<int, Task> */
    #[ORM\OneToMany(targetEntity: Task::class, mappedBy: 'assignee')]
    private Collection $assignedTasks;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'boolean', options: ['default' => true])]
    private bool $active = true;

    public function __construct(string $name, string $email, string $role = 'member')
    {
        $this->id            = Uuid::v7();
        $this->name          = $name;
        $this->email         = $email;
        $this->role          = $role;
        $this->createdAt     = new \DateTimeImmutable();
        $this->skills        = new ArrayCollection();
        $this->assignedTasks = new ArrayCollection();
    }

    // ── Identity ─────────────────────────────────────────────────────────────

    public function getId(): Uuid { return $this->id; }

    // ── Skills ────────────────────────────────────────────────────────────────

    public function addSkill(Skill $skill): void
    {
        if (!$this->skills->contains($skill)) {
            $this->skills->add($skill);
        }
    }

    public function removeSkill(Skill $skill): void
    {
        $this->skills->removeElement($skill);
    }

    /**
     * Compute current active workload (tasks not DONE).
     */
    public function getActiveWorkload(): int
    {
        return $this->assignedTasks
            ->filter(fn(Task $t) => !$t->getStatus()->isTerminal())
            ->count();
    }

    // ── Getters ───────────────────────────────────────────────────────────────

    public function getName(): string { return $this->name; }
    public function getEmail(): string { return $this->email; }
    public function getRole(): string { return $this->role; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function isActive(): bool { return $this->active; }

    /** @return Collection<int, Skill> */
    public function getSkills(): Collection { return $this->skills; }

    /** @return Collection<int, Task> */
    public function getAssignedTasks(): Collection { return $this->assignedTasks; }

    // ── Setters ───────────────────────────────────────────────────────────────

    public function setName(string $name): void { $this->name = $name; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function setRole(string $role): void { $this->role = $role; }
    public function deactivate(): void { $this->active = false; }
    public function activate(): void { $this->active = true; }
}
