<?php

declare(strict_types=1);

namespace App\Types;

enum DialogOutcomeType: string
{
    case PURCHASED = 'purchased';
    case NOT_PURCHASED = 'not_purchased';
    case IN_PROGRESS = 'in_progress';

    public const array ALL = [
        self::PURCHASED->value,
        self::NOT_PURCHASED->value,
        self::IN_PROGRESS->value,
    ];
}
