<?php

declare(strict_types=1);

namespace App\DTO\Rule;

use App\Core\Repositories\MappableInterface;

final readonly class RuleHandlerDTO implements MappableInterface
{
    public function __construct(
        public string $handler,
        public array $configSchema,
        public array $defaultConfig,
    ) {
    }

    public function map(): array
    {
        return [
            'handler' => $this->handler,
            'config_schema' => $this->configSchema,
            'default_config' => $this->defaultConfig,
        ];
    }
}
