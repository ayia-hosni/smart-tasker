<?php

declare(strict_types=1);

namespace App\Application\Service;

use App\Application\DTO\Request\CreateUserRequest;
use App\Application\DTO\Response\UserResponse;
use App\Domain\Entity\User;
use App\Domain\Repository\SkillRepositoryInterface;
use App\Domain\Repository\UserRepositoryInterface;
use Symfony\Component\Uid\Uuid;

final class CreateUserService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly SkillRepositoryInterface $skillRepository,
    ) {}

    public function create(CreateUserRequest $request): UserResponse
    {
        $user = new User(
            name:  $request->name,
            email: $request->email,
            role:  $request->role,
        );

        foreach ($request->skillIds as $skillId) {
            $skill = $this->skillRepository->findById(Uuid::fromString($skillId));
            if ($skill !== null) {
                $user->addSkill($skill);
            }
        }

        $this->userRepository->save($user);

        return UserResponse::fromEntity($user);
    }
}
