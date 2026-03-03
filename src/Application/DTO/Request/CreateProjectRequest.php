<?php

declare(strict_types=1);

namespace App\Application\DTO\Request;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateProjectRequest
{
    public function __construct(
        #[Assert\NotBlank]
        #[Assert\Length(min: 3, max: 255)]
        public readonly string $name,

        #[Assert\NotBlank]
        #[Assert\Uuid]
        public readonly string $ownerId,

        #[Assert\Length(max: 5000)]
        public readonly ?string $description = null,
    ) {}
}
