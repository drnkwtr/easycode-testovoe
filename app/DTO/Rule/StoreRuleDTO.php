<?php

declare(strict_types=1);

namespace App\DTO\Rule;

use App\Core\Http\Requests\RequestDTOInterface;
use App\Core\Repositories\MappableInterface;
use App\Types\EventSeverityType;
use Illuminate\Http\Request;

final readonly class StoreRuleDTO implements MappableInterface, RequestDTOInterface
{
    public function __construct(
        public string $code,
        public string $name,
        public string $handler,
        public EventSeverityType $severity,
        public ?string $description = null,
        public bool $isEnabled = true,
        public array $config = [],
        public int $sortOrder = 0,
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            code: $request->input('code'),
            name: $request->input('name'),
            handler: $request->input('handler'),
            severity: EventSeverityType::from($request->input('severity')),
            description: $request->input('description'),
            isEnabled: $request->boolean('is_enabled', true),
            config: $request->input('config', []),
            sortOrder: (int) $request->input('sort_order', 0),
        );
    }

    public function withConfig(array $config): self
    {
        return new self(
            code: $this->code,
            name: $this->name,
            handler: $this->handler,
            severity: $this->severity,
            description: $this->description,
            isEnabled: $this->isEnabled,
            config: $config,
            sortOrder: $this->sortOrder,
        );
    }

    public function map(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'handler' => $this->handler,
            'severity' => $this->severity->value,
            'is_enabled' => $this->isEnabled,
            'config' => $this->config,
            'sort_order' => $this->sortOrder,
        ];
    }
}
