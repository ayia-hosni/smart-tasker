<?php

declare(strict_types=1);

namespace App\Application\DTO\Response;

use App\Domain\Entity\Task;

final readonly class TaskResponse
{
    public string $id;
    public string $title;
    public ?string $description;
    public string $status;
    public string $statusLabel;
    public string $priority;
    public string $priorityLabel;
    public string $projectId;
    public string $projectName;
    public ?string $assigneeId;
    public ?string $assigneeName;
    public string $createdAt;
    public ?string $updatedAt;
    public ?string $dueDate;
    /** @var string[] */
    public array $requiredSkills;

    private function __construct(Task $task)
    {
        $this->id            = (string) $task->getId();
        $this->title         = $task->getTitle();
        $this->description   = $task->getDescription();
        $this->status        = $task->getStatus()->value;
        $this->statusLabel   = $task->getStatus()->label();
        $this->priority      = $task->getPriority()->value;
        $this->priorityLabel = $task->getPriority()->label();
        $this->projectId     = (string) $task->getProject()->getId();
        $this->projectName   = $task->getProject()->getName();
        $this->assigneeId    = $task->getAssignee() ? (string) $task->getAssignee()->getId() : null;
        $this->assigneeName  = $task->getAssignee()?->getName();
        $this->createdAt     = $task->getCreatedAt()->format(\DateTimeInterface::ATOM);
        $this->updatedAt     = $task->getUpdatedAt()?->format(\DateTimeInterface::ATOM);
        $this->dueDate       = $task->getDueDate()?->format(\DateTimeInterface::ATOM);
        $this->requiredSkills = $task->getRequiredSkills()
            ->map(fn($s) => $s->getName())
            ->toArray();
    }

    public static function fromEntity(Task $task): self
    {
        return new self($task);
    }
}
