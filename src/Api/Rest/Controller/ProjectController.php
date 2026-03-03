<?php

declare(strict_types=1);

namespace App\Api\Rest\Controller;

use App\Application\DTO\Request\CreateProjectRequest;
use App\Application\DTO\Response\ProjectResponse;
use App\Application\Service\CreateProjectService;
use App\Domain\Repository\ProjectRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/projects', name: 'api_projects_')]
final class ProjectController extends AbstractController
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projectRepository,
        private readonly CreateProjectService $createProjectService,
        private readonly ValidatorInterface $validator,
        private readonly SerializerInterface $serializer,
    ) {}

    /**
     * @OA\Get(path="/api/projects", summary="List all projects", tags={"Projects"})
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $projects = $this->projectRepository->findAll();
        return $this->json(array_map(fn($p) => ProjectResponse::fromEntity($p), $projects));
    }

    /**
     * @OA\Get(path="/api/projects/{id}", summary="Get a project", tags={"Projects"})
     */
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(string $id): JsonResponse
    {
        $project = $this->projectRepository->findById(Uuid::fromString($id));
        if ($project === null) {
            return $this->json(['error' => 'Project not found'], Response::HTTP_NOT_FOUND);
        }
        return $this->json(ProjectResponse::fromEntity($project));
    }

    /**
     * @OA\Post(
     *   path="/api/projects",
     *   summary="Create a project",
     *   tags={"Projects"},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"name","ownerId"},
     *       @OA\Property(property="name", type="string"),
     *       @OA\Property(property="ownerId", type="string", format="uuid"),
     *       @OA\Property(property="description", type="string")
     *     )
     *   ),
     *   @OA\Response(response=201, description="Created project")
     * )
     */
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $dto = $this->serializer->deserialize($request->getContent(), CreateProjectRequest::class, 'json');

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            $response = $this->createProjectService->create($dto);
            return $this->json($response, Response::HTTP_CREATED);
        } catch (\DomainException $e) {
            return $this->json(['error' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
}
