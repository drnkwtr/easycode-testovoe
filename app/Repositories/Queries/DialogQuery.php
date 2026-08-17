<?php

declare(strict_types=1);

namespace App\Repositories\Queries;

use App\Core\Repositories\Queries\AbstractQuery;

class DialogQuery extends AbstractQuery
{
    public const array RELATIONS = ['manager', 'client', 'messages', 'events', 'events.messages'];
}
