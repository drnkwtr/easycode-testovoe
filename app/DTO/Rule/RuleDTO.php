<?php

declare(strict_types=1);

namespace App\DTO\Rule;

use App\Core\DTO\Models\AbstractModelDTO;
use App\Types\EventSeverityType;
use Illuminate\Database\Eloquent\Model;

final readonly class RuleDTO extends AbstractModelDTO
{
    public function __construct(
        public int $id,
        public string $code,
        public string $name,
        public ?string $description,
        public string $handler,
        public EventSeverityType $severity,
        public bool $isEnabled,
        public array $config,
        public int $sortOrder,
    ) {
    }

    public static function fromModel(Model $model): self
    {
        return new self(
            id: $model->getAttribute('id'),
            code: $model->getAttribute('code'),
            name: $model->getAttribute('name'),
            description: $model->getAttribute('description'),
            handler: $model->getAttribute('handler'),
            severity: $model->getAttribute('severity'),
            isEnabled: $model->getAttribute('is_enabled'),
            config: $model->getAttribute('config') ?? [],
            sortOrder: $model->getAttribute('sort_order'),
        );
    }

    public function config(string $key, mixed $default = null): mixed
    {
        return data_get($this->config, $key, $default);
    }

    public function map(): array
    {
        return [
            'id' => $this->id,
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
