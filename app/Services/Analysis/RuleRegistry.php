<?php

declare(strict_types=1);

namespace App\Services\Analysis;

use Illuminate\Contracts\Container\Container;
use InvalidArgumentException;

final readonly class RuleRegistry
{
    public function __construct(
        private Container $container,
        /** @var array<string, class-string<RuleAnalyzer>> */
        private array $handlers,
    ) {
    }

    public function handlers(): array
    {
        return $this->handlers;
    }

    public function has(string $handler): bool
    {
        return isset($this->handlers[$handler]);
    }

    public function classFor(string $handler): string
    {
        if (! $this->has($handler)) {
            throw new InvalidArgumentException("Неизвестный обработчик правила: {$handler}");
        }

        return $this->handlers[$handler];
    }

    public function resolve(string $handler): RuleAnalyzer
    {
        return $this->container->make($this->classFor($handler));
    }
}
