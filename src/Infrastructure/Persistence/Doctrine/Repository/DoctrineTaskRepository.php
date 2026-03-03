<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Doctrine\Repository;

use App\Domain\Entity\Task;
use App\Domain\Entity\User;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Domain\ValueObject\TaskStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Uid\Uuid;

/**
 * @extends ServiceEntityRepository<Task>
 */
final class DoctrineTaskRepository extends ServiceEntityRepository implements TaskRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    public function findById(Uuid $id): ?Task
    {
        return $this->find($id);
    }

    /** @return Task[] */
    public function findAll(): array
    {
        return parent::findAll();
    }

    /** @return Task[] */
    public function findByAssignee(User $user): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.assignee = :user')
            ->setParameter('user', $user)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return Task[] */
    public function findByStatus(TaskStatus $status): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.status = :status')
            ->setParameter('status', $status->value)
            ->getQuery()
            ->getResult();
    }

    /** @return Task[] */
    public function findUnassigned(): array
    {
        return $this->createQueryBuilder('t')
            ->where('t.assignee IS NULL')
            ->andWhere('t.status != :done')
            ->setParameter('done', TaskStatus::DONE->value)
            ->getQuery()
            ->getResult();
    }

    public function save(Task $task): void
    {
        $this->getEntityManager()->persist($task);
        $this->getEntityManager()->flush();
    }

    public function remove(Task $task): void
    {
        $this->getEntityManager()->remove($task);
        $this->getEntityManager()->flush();
    }
}
