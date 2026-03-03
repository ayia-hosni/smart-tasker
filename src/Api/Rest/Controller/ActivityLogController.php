<?php

declare(strict_types=1);

namespace App\Api\Rest\Controller;

use App\Domain\Entity\ActivityLog;
use App\Infrastructure\Persistence\Doctrine\Repository\DoctrineActivityLogRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/activity-logs', name: 'api_activity_logs_')]
final class ActivityLogController extends AbstractController
{
    public function __construct(
        private readonly DoctrineActivityLogRepository $repository,
    ) {}

    /**
     * @OA\Get(
     *   path="/api/activity-logs",
     *   summary="Get recent activity logs",
     *   tags={"ActivityLogs"}
     * )
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $logs = $this->repository->findRecent(50);

        $data = array_map(fn(ActivityLog $log) => [
            'id'         => (string) $log->getId(),
            'action'     => $log->getAction(),
            'context'    => $log->getContext(),
            'actor'      => $log->getActor()?->getEmail(),
            'occurredAt' => $log->getOccurredAt()->format(\DateTimeInterface::ATOM),
        ], $logs);

        return $this->json($data);
    }
}
