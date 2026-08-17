<?php

declare(strict_types=1);

namespace Tests\Feature\Analysis;

use App\DTO\Analysis\DialogContextDTO;
use App\DTO\Rule\RuleDTO;
use App\Services\Analysis\RuleAnalyzer;
use RuntimeException;

final readonly class ThrowingRule implements RuleAnalyzer
{
    public static function handler(): string
    {
        return 'boom';
    }

    public static function configSchema(): array
    {
        return [];
    }

    public static function defaultConfig(): array
    {
        return [];
    }

    public function analyze(DialogContextDTO $dialog, RuleDTO $rule): array
    {
        throw new RuntimeException('Правило сломалось');
    }
}
