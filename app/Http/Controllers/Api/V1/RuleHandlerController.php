<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Core\Http\Controllers\ApiController;
use App\Http\Requests\Rule\IndexRuleHandlerRequest;
use App\Http\Resources\RuleHandlerResource;
use App\Services\Rule\RuleService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class RuleHandlerController extends ApiController
{
    public function __construct(
        private readonly RuleService $service,
    ) {
    }

    #[OA\Get(
        path: '/v1/rule-handlers',
        summary: 'Обработчики правил',
        description: 'Реестр классов-обработчиков со схемой конфига: по нему UI строит форму создания и редактирования правила.',
        tags: ['Правила'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'OK',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/RuleHandlerResource')),
                    ],
                    type: 'object',
                ),
            ),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ],
    )]
    public function index(IndexRuleHandlerRequest $request): AnonymousResourceCollection
    {
        return RuleHandlerResource::collection($this->service->handlers());
    }
}
