<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Skill;
use Symfony\Component\Uid\Uuid;

interface SkillRepositoryInterface
{
    public function findById(Uuid $id): ?Skill;

    public function findByName(string $name): ?Skill;

    /** @return Skill[] */
    public function findAll(): array;

    public function save(Skill $skill): void;
}
