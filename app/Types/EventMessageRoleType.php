<?php

declare(strict_types=1);

namespace App\Types;

enum EventMessageRoleType: string
{
    case TRIGGER = 'trigger';
    case CONTEXT = 'context';

    public const array ALL = [
        self::TRIGGER->value,
        self::CONTEXT->value,
    ];
}
