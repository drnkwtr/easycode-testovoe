<?php

declare(strict_types=1);

namespace App\Types;

enum RolesType: string
{
    case ADMIN = 'admin';
    case MANAGER = 'manager';

    public const array ALL = [
        self::ADMIN->value,
        self::MANAGER->value,
    ];
}
