<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\DTO\Request\CreateTaskRequest;
use App\Application\DTO\Response\TaskResponse;
use App\Domain\Entity\Task;
use App\Domain\Exception\ProjectNotFoundException;
use App\Domain\Repository\ProjectRepositoryInterface;
use App\Domain\Repository\SkillRepositoryInterface;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Domain\ValueObject\PriorityLevel;
use Symfony\Component\Uid\Uuid;

final class CreateTaskService
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly SkillRepositoryInterface $skillRepository,
    ) {}

    public function create(CreateTaskRequest $request): TaskResponse
    {
        $project = $this->projectRepository->findById(Uuid::fromString($request->projectId))
            ?? throw new ProjectNotFoundException($request->projectId);

        $priority = PriorityLevel::from($request->priority);
        $dueDate  = $request->dueDate ? new \DateTimeImmutable($request->dueDate) : null;

        $task = new Task(
            title:       $request->title,
            project:     $project,
            priority:    $priority,
            description: $request->description,
            dueDate:     $dueDate,
        );

        foreach ($request->requiredSkillIds as $skillId) {
            $skill = $this->skillRepository->findById(Uuid::fromString($skillId));
            if ($skill !== null) {
                $task->addRequiredSkill($skill);
            }
        }

        $this->taskRepository->save($task);

        return TaskResponse::fromEntity($task);
    }
}
