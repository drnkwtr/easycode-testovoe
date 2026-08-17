<?php

declare(strict_types=1);

use App\Services\Analysis\Rules\ClientGhostingRule;
use App\Services\Analysis\Rules\KeywordMatchRule;
use App\Services\Analysis\Rules\ManagerMonologueRule;
use App\Services\Analysis\Rules\NoNextStepRule;
use App\Services\Analysis\Rules\SlowResponseRule;
use App\Services\Analysis\Rules\UnansweredQuestionRule;

return [
    'handlers' => [
        SlowResponseRule::handler() => SlowResponseRule::class,
        ClientGhostingRule::handler() => ClientGhostingRule::class,
        UnansweredQuestionRule::handler() => UnansweredQuestionRule::class,
        KeywordMatchRule::handler() => KeywordMatchRule::class,
        NoNextStepRule::handler() => NoNextStepRule::class,
        ManagerMonologueRule::handler() => ManagerMonologueRule::class,
    ],
];
