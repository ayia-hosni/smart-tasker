<?php

declare(strict_types=1);

namespace App\Application\DTO\Request;

use App\Domain\ValueObject\TaskStatus;
use Symfony\Component\Validator\Constraints as Assert;

final class UpdateTaskStatusRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Choice(callback: [TaskStatus::class, 'cases'])]
        public readonly string $status,
    ) {}
}
