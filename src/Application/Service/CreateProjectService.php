<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\DTO\Request\CreateProjectRequest;
use App\Application\DTO\Response\ProjectResponse;
use App\Domain\Entity\Project;
use App\Domain\Exception\UserNotFoundException;
use App\Domain\Repository\ProjectRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final class CreateProjectService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    public function create(CreateProjectRequest $request): ProjectResponse
    {
        $owner = $this->userRepository->findById(Uuid::fromString($request->ownerId))
            ?? throw new UserNotFoundException($request->ownerId);

        $project = new Project(
            name:        $request->name,
            owner:       $owner,
            description: $request->description,
        );

        $this->projectRepository->save($project);

        return ProjectResponse::fromEntity($project);
    }
}
