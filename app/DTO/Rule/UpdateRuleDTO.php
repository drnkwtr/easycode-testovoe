<?php

declare(strict_types=1);

namespace App\DTO\Rule;

use App\Core\Http\Requests\RequestDTOInterface;
use App\Core\Repositories\MappableInterface;
use App\Types\EventSeverityType;
use Illuminate\Http\Request;

final readonly class UpdateRuleDTO implements MappableInterface, RequestDTOInterface
{
    public function __construct(
        public array $sentKeys,
        public ?string $name = null,
        public ?string $description = null,
        public ?EventSeverityType $severity = null,
        public ?bool $isEnabled = null,
        public ?array $config = null,
        public ?int $sortOrder = null,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        $severity = $request->input('severity');

        return new self(
            sentKeys: $request->keys(),
            name: $request->input('name'),
            description: $request->input('description'),
            severity: $severity === null ? null : EventSeverityType::from($severity),
            isEnabled: $request->has('is_enabled') ? $request->boolean('is_enabled') : null,
            config: $request->input('config'),
            sortOrder: $request->has('sort_order') ? $request->integer('sort_order') : null,
        );
    }

    public function withConfig(array $config): self
    {
        return new self(
            sentKeys: $this->sentKeys,
            name: $this->name,
            description: $this->description,
            severity: $this->severity,
            isEnabled: $this->isEnabled,
            config: $config,
            sortOrder: $this->sortOrder,
        );
    }

    public function map(): array
    {
        $attributes = [
            'name' => $this->name,
            'description' => $this->description,
            'severity' => $this->severity?->value,
            'is_enabled' => $this->isEnabled,
            'config' => $this->config,
            'sort_order' => $this->sortOrder,
        ];

        return array_filter(
            $attributes,
            fn (string $key) => in_array($key, $this->sentKeys, true),
            ARRAY_FILTER_USE_KEY,
        );
    }
}
