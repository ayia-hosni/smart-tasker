<?php

declare(strict_types=1);

namespace App\Domain\ValueObject;

enum PriorityLevel: string
{
    case LOW      = 'low';
    case MEDIUM   = 'medium';
    case HIGH     = 'high';
    case CRITICAL = 'critical';

    public function numericWeight(): int
    {
        return match($this) {
            self::LOW      => 1,
            self::MEDIUM   => 2,
            self::HIGH     => 3,
            self::CRITICAL => 4,
        };
    }

    public function label(): string
    {
        return match($this) {
            self::LOW      => 'Low',
            self::MEDIUM   => 'Medium',
            self::HIGH     => 'High',
            self::CRITICAL => 'Critical',
        };
    }
}
