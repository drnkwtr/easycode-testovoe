<?php

declare(strict_types=1);

namespace App\Types;

enum EventSeverityType: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public const array ALL = [
        self::LOW->value,
        self::MEDIUM->value,
        self::HIGH->value,
    ];

    public function weight(): int
    {
        return match ($this) {
            self::LOW => 1,
            self::MEDIUM => 2,
            self::HIGH => 3,
        };
    }
}
