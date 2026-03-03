<?php

declare(strict_types=1);

namespace App\Api\Rest\Controller;

use App\Application\DTO\Request\CreateUserRequest;
use App\Application\DTO\Response\UserResponse;
use App\Application\Service\CreateUserService;
use App\Domain\Exception\UserNotFoundException;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Uid\Uuid;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/users', name: 'api_users_')]
final class UserController extends AbstractController
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly CreateUserService $createUserService,
        private readonly ValidatorInterface $validator,
        private readonly SerializerInterface $serializer,
    ) {}

    /**
     * @OA\Get(path="/api/users", summary="List all active users", tags={"Users"})
     */
    #[Route('', name: 'list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        $users = $this->userRepository->findAllActive();
        return $this->json(array_map(fn($u) => UserResponse::fromEntity($u), $users));
    }

    /**
     * @OA\Get(path="/api/users/{id}", summary="Get a user", tags={"Users"})
     */
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(string $id): JsonResponse
    {
        $user = $this->userRepository->findById(Uuid::fromString($id));
        if ($user === null) {
            return $this->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }
        return $this->json(UserResponse::fromEntity($user));
    }

    /**
     * @OA\Post(
     *   path="/api/users",
     *   summary="Create a user",
     *   tags={"Users"},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"name","email"},
     *       @OA\Property(property="name", type="string"),
     *       @OA\Property(property="email", type="string", format="email"),
     *       @OA\Property(property="role", type="string", enum={"member","lead","admin"}),
     *       @OA\Property(property="skillIds", type="array", @OA\Items(type="string", format="uuid"))
     *     )
     *   ),
     *   @OA\Response(response=201, description="Created user")
     * )
     */
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $dto = $this->serializer->deserialize($request->getContent(), CreateUserRequest::class, 'json');

        $errors = $this->validator->validate($dto);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $response = $this->createUserService->create($dto);
        return $this->json($response, Response::HTTP_CREATED);
    }
}
