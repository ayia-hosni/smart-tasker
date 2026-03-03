<?php

declare(strict_types=1);

namespace App\Domain\Repository;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\ValueObject\TaskStatus;
use Symfony\Component\Uid\Uuid;

interface TaskRepositoryInterface
{
    public function findById(Uuid $id): ?Task;

    /** @return Task[] */
    public function findAll(): array;

    /** @return Task[] */
    public function findByAssignee(User $user): array;

    /** @return Task[] */
    public function findByStatus(TaskStatus $status): array;

    /** @return Task[] */
    public function findUnassigned(): array;

    public function save(Task $task): void;

    public function remove(Task $task): void;
}
