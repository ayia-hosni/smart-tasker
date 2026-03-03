<?php

declare(strict_types=1);

namespace App\Api\Rest\Controller;

use App\Application\DTO\Request\CreateTaskRequest;
use App\Application\DTO\Request\AssignTaskRequest;
use App\Application\DTO\Request\UpdateTaskStatusRequest;
use App\Application\DTO\Response\TaskResponse;
use App\Application\Service\AssignTaskService;
use App\Application\Service\CreateTaskService;
use App\Application\Service\RecommendTaskService;
use App\Domain\Entity\ActivityLog;
use App\Domain\Event\TaskStatusChangedEvent;
use App\Domain\Exception\TaskNotFoundException;
use App\Domain\Repository\TaskRepositoryInterface;
use App\Domain\ValueObject\TaskStatus;
use App\Application\Service\ActivityLoggerService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/tasks', name: 'api_tasks_')]
final class TaskController extends AbstractController
{
    public function __construct(
        private readonly TaskRepositoryInterface $taskRepository,
        private readonly CreateTaskService $createTaskService,
        private readonly AssignTaskService $assignTaskService,
        private readonly RecommendTaskService $recommendTaskService,
        private readonly ActivityLoggerService $activityLogger,
        private readonly MessageBusInterface $eventBus,
        private readonly ValidatorInterface $validator,
        private readonly SerializerInterface $serializer,
    ) {}

    /**
     * @OA\Get(
     *   path="/api/tasks",
     *   summary="List all tasks",
     *   tags={"Tasks"},
     *   @OA\Response(response=200, description="Array of tasks")
     * )
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $tasks = $this->taskRepository->findAll();
        $data  = array_map(fn($t) => TaskResponse::fromEntity($t), $tasks);

        return $this->json($data);
    }

    /**
     * @OA\Get(
     *   path="/api/tasks/{id}",
     *   summary="Get a single task",
     *   tags={"Tasks"}
     * )
     */
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(string $id): JsonResponse
    {
        $task = $this->taskRepository->findById(Uuid::fromString($id));

        if ($task === null) {
            return $this->json(['error' => 'Task not found'], Response::HTTP_NOT_FOUND);
        }

        return $this->json(TaskResponse::fromEntity($task));
    }

    /**
     * @OA\Post(
     *   path="/api/tasks",
     *   summary="Create a new task",
     *   tags={"Tasks"},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"title","projectId"},
     *       @OA\Property(property="title", type="string"),
     *       @OA\Property(property="projectId", type="string", format="uuid"),
     *       @OA\Property(property="priority", type="string", enum={"low","medium","high","critical"}),
     *       @OA\Property(property="description", type="string"),
     *       @OA\Property(property="dueDate", type="string", format="date-time"),
     *       @OA\Property(property="requiredSkillIds", type="array", @OA\Items(type="string", format="uuid"))
     *     )
     *   ),
     *   @OA\Response(response=201, description="Created task")
     * )
     */
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $dto = $this->serializer->deserialize($request->getContent(), CreateTaskRequest::class, 'json');

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $response = $this->createTaskService->create($dto);
            return $this->json($response, Response::HTTP_CREATED);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * @OA\Patch(
     *   path="/api/tasks/{id}/status",
     *   summary="Update task status",
     *   tags={"Tasks"}
     * )
     */
    #[Route('/{id}/status', name: 'update_status', methods: ['PATCH'])]
    public function updateStatus(string $id, Request $request): JsonResponse
    {
        $task = $this->taskRepository->findById(Uuid::fromString($id));
        if ($task === null) {
            return $this->json(['error' => 'Task not found'], Response::HTTP_NOT_FOUND);
        }

        $dto    = $this->serializer->deserialize($request->getContent(), UpdateTaskStatusRequest::class, 'json');
        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $previous = $task->getStatus();
            $newStatus = TaskStatus::from($dto->status);
            $task->transitionTo($newStatus);
            $this->taskRepository->save($task);

            $this->eventBus->dispatch(TaskStatusChangedEvent::fromTask($task, $previous));

            $this->activityLogger->log(new ActivityLog(
                action:  'task.status_changed',
                context: [
                    'task_id'  => (string) $task->getId(),
                    'previous' => $previous->value,
                    'new'      => $newStatus->value,
                ],
            ));

            return $this->json(TaskResponse::fromEntity($task));
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_CONFLICT);
        }
    }

    /**
     * @OA\Post(
     *   path="/api/tasks/{id}/assign",
     *   summary="Assign a user to a task",
     *   tags={"Tasks"}
     * )
     */
    #[Route('/{id}/assign', name: 'assign', methods: ['POST'])]
    public function assign(string $id, Request $request): JsonResponse
    {
        $dto = $this->serializer->deserialize($request->getContent(), AssignTaskRequest::class, 'json');

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $response = $this->assignTaskService->assign($id, $dto);
            return $this->json($response);
        } catch (TaskNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }

    /**
     * @OA\Get(
     *   path="/api/tasks/{id}/recommend",
     *   summary="Get the recommended user for a task",
     *   tags={"Tasks"}
     * )
     */
    #[Route('/{id}/recommend', name: 'recommend', methods: ['GET'])]
    public function recommend(string $id): JsonResponse
    {
        try {
            $userResponse = $this->recommendTaskService->recommendFor($id);

            if ($userResponse === null) {
                return $this->json(['message' => 'No suitable user found'], Response::HTTP_OK);
            }

            return $this->json($userResponse);
        } catch (TaskNotFoundException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * @OA\Delete(
     *   path="/api/tasks/{id}",
     *   summary="Delete a task",
     *   tags={"Tasks"}
     * )
     */
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(string $id): JsonResponse
    {
        $task = $this->taskRepository->findById(Uuid::fromString($id));
        if ($task === null) {
            return $this->json(['error' => 'Task not found'], Response::HTTP_NOT_FOUND);
        }

        $this->taskRepository->remove($task);

        return $this->json(null, Response::HTTP_NO_CONTENT);
    }
}
