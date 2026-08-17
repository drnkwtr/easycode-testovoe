<?php

declare(strict_types=1);

namespace App\Services\Rule;

use App\DTO\Rule\RuleHandlerDTO;
use App\Services\Analysis\RuleRegistry;
use Illuminate\Support\Collection;

final readonly class RuleService
{
    public function __construct(
        private RuleRegistry $registry,
    ) {
    }

    public function handlers(): Collection
    {
        return collect($this->registry->handlers())
            ->map(fn (string $class, string $handler) => new RuleHandlerDTO(
                handler: $handler,
                configSchema: $class::configSchema(),
                defaultConfig: $class::defaultConfig(),
            ))
            ->values();
    }

    /**
     * @return list<string>
     */
    public function handlerKeys(): array
    {
        return array_keys($this->registry->handlers());
    }

    public function normalizeConfig(string $handler, array $config): array
    {
        $class = $this->registry->classFor($handler);
        $normalized = $class::defaultConfig();

        foreach ($class::configSchema() as $field) {
            $key = $field['key'];

            if (! array_key_exists($key, $config)) {
                continue;
            }

            $normalized[$key] = $this->cast($field, $config[$key]);
        }

        return $normalized;
    }

    private function cast(array $field, mixed $value): mixed
    {
        return match ($field['type']) {
            'integer' => max((int) $value, (int) ($field['min'] ?? PHP_INT_MIN)),
            'list' => array_values(array_filter(array_map(
                static fn (mixed $item) => trim((string) $item),
                (array) $value,
            ))),
            'select' => in_array($value, $field['options'] ?? [], true) ? $value : $field['default'],
            default => $value,
        };
    }
}
