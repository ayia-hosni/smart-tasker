<?php

declare(strict_types=1);

namespace App\Domain\Exception;

use Symfony\Component\Uid\Uuid;

final class UserNotFoundException extends \DomainException
{
    public function __construct(Uuid|string $id)
    {
        parent::__construct(sprintf('User with ID "%s" was not found.', $id));
    }
}
