<?php

declare(strict_types=1);

namespace App\Application\DTO\Request;

use App\Domain\ValueObject\PriorityLevel;
use Symfony\Component\Validator\Constraints as Assert;

final class CreateTaskRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(min: 3, max: 255)]
        public readonly string $title,

        #[Assert\NotBlank]
        #[Assert\Uuid]
        public readonly string $projectId,

        #[Assert\Choice(callback: [PriorityLevel::class, 'cases'])]
        public readonly string $priority = 'medium',

        #[Assert\Length(max: 5000)]
        public readonly ?string $description = null,

        public readonly ?string $dueDate = null,

        /** @var string[] */
        public readonly array $requiredSkillIds = [],
    ) {}
}
