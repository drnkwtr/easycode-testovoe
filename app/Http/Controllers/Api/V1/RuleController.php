<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Rule\StoreRuleAction;
use App\Actions\Rule\UpdateRuleAction;
use App\Core\Http\Controllers\ApiController;
use App\Http\Requests\Rule\DestroyRuleRequest;
use App\Http\Requests\Rule\IndexRuleRequest;
use App\Http\Requests\Rule\ShowRuleRequest;
use App\Http\Requests\Rule\StoreRuleRequest;
use App\Http\Requests\Rule\UpdateRuleRequest;
use App\Http\Resources\RuleCollectionResource;
use App\Http\Resources\RuleResource;
use App\Models\AnalysisRule;
use App\Repositories\AnalysisRuleRepository;
use App\Repositories\Queries\RuleQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use OpenApi\Attributes as OA;

class RuleController extends ApiController
{
    public function __construct(
        private readonly AnalysisRuleRepository $repository,
        private readonly StoreRuleAction $storeAction,
        private readonly UpdateRuleAction $updateAction,
    ) {
    }

    #[OA\Get(
        path: '/v1/rules',
        summary: 'Список правил анализа',
        description: 'Доступен и менеджеру (только чтение), и администратору.',
        tags: ['Правила'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'perPage', description: '-1 — отдать все правила', in: 'query', schema: new OA\Schema(type: 'integer', example: -1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/RuleCollectionResource')),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
        ],
    )]
    public function index(IndexRuleRequest $request): RuleCollectionResource
    {
        return new RuleCollectionResource(
            $this->repository->index(new RuleQuery($request->toDto()))
        );
    }

    #[OA\Get(
        path: '/v1/rules/{rule}',
        summary: 'Просмотр правила',
        tags: ['Правила'],
        parameters: [
            new OA\Parameter(name: 'rule', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/RuleResource')),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 404, description: 'Правило не найдено'),
        ],
    )]
    public function show(ShowRuleRequest $request, AnalysisRule $rule): RuleResource
    {
        return new RuleResource($this->repository->toDto($rule));
    }

    #[OA\Post(
        path: '/v1/rules',
        summary: 'Создание правила',
        description: 'Новое правило поверх существующего обработчика — способ добавить проверку без единой строчки кода.',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/StoreRuleRequest')),
        tags: ['Правила'],
        responses: [
            new OA\Response(response: 201, description: 'Правило создано', content: new OA\JsonContent(ref: '#/components/schemas/RuleResource')),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ],
    )]
    public function store(StoreRuleRequest $request): JsonResponse
    {
        return new RuleResource($this->storeAction->do($request->toDto()))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    #[OA\Patch(
        path: '/v1/rules/{rule}',
        summary: 'Изменение правила',
        description: 'Тем же запросом правило включается и выключается — `is_enabled`.',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UpdateRuleRequest')),
        tags: ['Правила'],
        parameters: [
            new OA\Parameter(name: 'rule', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/RuleResource')),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 404, description: 'Правило не найдено'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ],
    )]
    public function update(UpdateRuleRequest $request, AnalysisRule $rule): RuleResource
    {
        return new RuleResource($this->updateAction->do($rule->getKey(), $request->toDto()));
    }

    #[OA\Delete(
        path: '/v1/rules/{rule}',
        summary: 'Удаление правила',
        description: 'Найденные события остаются: у них сохраняется снимок `rule_code`, а связь с правилом обнуляется.',
        tags: ['Правила'],
        parameters: [
            new OA\Parameter(name: 'rule', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Правило удалено'),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 404, description: 'Правило не найдено'),
        ],
    )]
    public function destroy(DestroyRuleRequest $request, AnalysisRule $rule): Response
    {
        $this->repository->destroy($rule->getKey());

        return response()->noContent();
    }
}
