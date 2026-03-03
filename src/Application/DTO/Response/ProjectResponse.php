<?php

declare(strict_types=1);

namespace App\Application\DTO\Response;

use App\Domain\Entity\Project;

final readonly class ProjectResponse
{
    public string $id;
    public string $name;
    public ?string $description;
    public string $ownerId;
    public string $ownerName;
    public bool $active;
    public int $taskCount;
    public string $createdAt;

    private function __construct(Project $project)
    {
        $this->id          = (string) $project->getId();
        $this->name        = $project->getName();
        $this->description = $project->getDescription();
        $this->ownerId     = (string) $project->getOwner()->getId();
        $this->ownerName   = $project->getOwner()->getName();
        $this->active      = $project->isActive();
        $this->taskCount   = $project->getTasks()->count();
        $this->createdAt   = $project->getCreatedAt()->format(\DateTimeInterface::ATOM);
    }

    public static function fromEntity(Project $project): self
    {
        return new self($project);
    }
}
