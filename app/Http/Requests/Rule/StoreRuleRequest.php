<?php

declare(strict_types=1);

namespace App\Http\Requests\Rule;

use App\Core\Http\Requests\AbstractRequest;
use App\DTO\Rule\StoreRuleDTO;
use App\Models\AnalysisRule;
use App\Services\Rule\RuleService;
use App\Types\EventSeverityType;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Validation\Rule;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'StoreRuleRequest',
    title: 'StoreRuleRequest',
    required: ['code', 'name', 'handler', 'severity'],
    properties: [
        new OA\Property(property: 'code', description: 'Уникальный код правила, уезжает снимком в события', type: 'string', maxLength: 64, example: 'delivery_questions'),
        new OA\Property(property: 'name', type: 'string', maxLength: 255, example: 'Вопросы о доставке'),
        new OA\Property(property: 'description', type: 'string', example: 'Клиент спрашивал про сроки доставки', nullable: true),
        new OA\Property(property: 'handler', description: 'Ключ обработчика из GET /v1/rule-handlers', type: 'string', example: 'keyword_match'),
        new OA\Property(property: 'severity', type: 'string', enum: EventSeverityType::ALL, example: 'low'),
        new OA\Property(property: 'is_enabled', type: 'boolean', example: true),
        new OA\Property(
            property: 'config',
            description: 'Параметры по схеме обработчика; лишние ключи отбрасываются, недостающие берутся из default_config',
            type: 'object',
            example: ['keywords' => ['доставка', 'когда привезёте'], 'sender' => 'client', 'min_hits' => 1],
        ),
        new OA\Property(property: 'sort_order', type: 'integer', example: 10),
    ],
    type: 'object',
)]
class StoreRuleRequest extends AbstractRequest
{
    public function authorize(Gate $gate): bool
    {
        return $gate->allows('create', AnalysisRule::class);
    }

    public function rules(RuleService $service): array
    {
        return [
            'code' => ['required', 'string', 'max:64', 'regex:/^[a-z0-9_]+$/', Rule::unique('analysis_rules')],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'handler' => ['required', 'string', Rule::in($service->handlerKeys())],
            'severity' => ['required', Rule::in(EventSeverityType::ALL)],
            'is_enabled' => ['sometimes', 'boolean'],
            'config' => ['sometimes', 'array'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
        ];
    }

    public function toDto(): StoreRuleDTO
    {
        return StoreRuleDTO::fromRequest($this);
    }
}
