<?php

declare(strict_types=1);

namespace App\Domain\Entity;

use App\Domain\ValueObject\PriorityLevel;
use App\Domain\ValueObject\TaskStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

#[ORM\Entity]
#[ORM\Table(name: 'tasks')]
#[ORM\HasLifecycleCallbacks]
class Task
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', unique: true)]
    private Uuid $id;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description;

    #[ORM\Column(type: 'string', enumType: TaskStatus::class)]
    private TaskStatus $status;

    #[ORM\Column(type: 'string', enumType: PriorityLevel::class)]
    private PriorityLevel $priority;

    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'tasks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private Project $project;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'assignedTasks')]
    #[ORM\JoinColumn(nullable: true)]
    private ?User $assignee = null;

    /** @var Collection<int, Skill> */
    #[ORM\ManyToMany(targetEntity: Skill::class)]
    #[ORM\JoinTable(name: 'task_required_skills')]
    private Collection $requiredSkills;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $dueDate;

    public function __construct(
        string $title,
        Project $project,
        PriorityLevel $priority = PriorityLevel::MEDIUM,
        ?string $description = null,
        ?\DateTimeImmutable $dueDate = null,
    ) {
        $this->id             = Uuid::v7();
        $this->title          = $title;
        $this->project        = $project;
        $this->priority       = $priority;
        $this->description    = $description;
        $this->dueDate        = $dueDate;
        $this->status         = TaskStatus::TODO;
        $this->createdAt      = new \DateTimeImmutable();
        $this->requiredSkills = new ArrayCollection();
    }

    // ── Identity ─────────────────────────────────────────────────────────────

    public function getId(): Uuid { return $this->id; }

    // ── State Machine ─────────────────────────────────────────────────────────

    public function transitionTo(TaskStatus $next): void
    {
        if (!$this->status->canTransitionTo($next)) {
            throw new \DomainException(
                sprintf('Cannot transition task from [%s] to [%s].', $this->status->value, $next->value)
            );
        }
        $this->status = $next;
    }

    public function assign(User $user): void
    {
        $this->assignee = $user;
    }

    public function unassign(): void
    {
        $this->assignee = null;
    }

    public function addRequiredSkill(Skill $skill): void
    {
        if (!$this->requiredSkills->contains($skill)) {
            $this->requiredSkills->add($skill);
        }
    }

    // ── Getters ───────────────────────────────────────────────────────────────

    public function getTitle(): string { return $this->title; }
    public function getDescription(): ?string { return $this->description; }
    public function getStatus(): TaskStatus { return $this->status; }
    public function getPriority(): PriorityLevel { return $this->priority; }
    public function getProject(): Project { return $this->project; }
    public function getAssignee(): ?User { return $this->assignee; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }
    public function getDueDate(): ?\DateTimeImmutable { return $this->dueDate; }

    /** @return Collection<int, Skill> */
    public function getRequiredSkills(): Collection { return $this->requiredSkills; }

    // ── Setters ───────────────────────────────────────────────────────────────

    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(?string $description): void { $this->description = $description; }
    public function setPriority(PriorityLevel $priority): void { $this->priority = $priority; }
    public function setDueDate(?\DateTimeImmutable $dueDate): void { $this->dueDate = $dueDate; }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
