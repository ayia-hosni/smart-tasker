<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use Symfony\Component\Uid\Uuid;

final class TaskNotFoundException extends \DomainException
{
    public function __construct(Uuid|string $id)
    {
        parent::__construct(sprintf('Task with ID "%s" was not found.', $id));
    }
}
