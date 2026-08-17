<?php

declare(strict_types=1);

namespace App\Services\Analysis;

use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Rule\RuleDTO;

interface RuleAnalyzer
{
    public static function handler(): string;

    public static function configSchema(): array;

    public static function defaultConfig(): array;

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array;
}
