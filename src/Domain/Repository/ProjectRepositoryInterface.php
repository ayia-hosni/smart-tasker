<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Project;
use Symfony\Component\Uid\Uuid;

interface ProjectRepositoryInterface
{
    public function findById(Uuid $id): ?Project;

    /** @return Project[] */
    public function findAll(): array;

    /** @return Project[] */
    public function findActive(): array;

    public function save(Project $project): void;

    public function remove(Project $project): void;
}
