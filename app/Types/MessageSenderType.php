<?php

declare(strict_types=1);

namespace App\Types;

enum MessageSenderType: string
{
    case CLIENT = 'client';
    case MANAGER = 'manager';
    case SYSTEM = 'system';

    public const array ALL = [
        self::CLIENT->value,
        self::MANAGER->value,
        self::SYSTEM->value,
    ];
}
