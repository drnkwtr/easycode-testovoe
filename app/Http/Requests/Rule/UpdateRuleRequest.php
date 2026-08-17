<?php

declare(strict_types=1);

namespace App\Http\Requests\Rule;

use App\Core\Http\Requests\AbstractRequest;
use App\DTO\Rule\UpdateRuleDTO;
use App\Types\EventSeverityType;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'UpdateRuleRequest',
    title: 'UpdateRuleRequest',
    description: 'Все поля необязательны: приходит только то, что меняем. Включение и выключение правила — это `is_enabled`.',
    properties: [
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Долгий ответ менеджера'),
        new OA\Property(property: 'description', type: 'string', nullable: true),
        new OA\Property(property: 'severity', type: 'string', enum: EventSeverityType::ALL, example: 'medium'),
        new OA\Property(property: 'is_enabled', type: 'boolean', example: false),
        new OA\Property(property: 'config', type: 'object', example: ['threshold_minutes' => 45]),
        new OA\Property(property: 'sort_order', type: 'integer', example: 10),
    ],
    type: 'object',
)]
class UpdateRuleRequest extends AbstractRequest
{
    public function authorize(Gate $gate): bool
    {
        return $gate->allows('update', $this->route('rule'));
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'severity' => ['sometimes', Rule::in(EventSeverityType::ALL)],
            'is_enabled' => ['sometimes', 'boolean'],
            'config' => ['sometimes', 'array'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function toDto(): UpdateRuleDTO
    {
        return UpdateRuleDTO::fromRequest($this);
    }
}
