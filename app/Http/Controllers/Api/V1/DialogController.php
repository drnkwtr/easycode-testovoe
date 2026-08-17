<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Actions\Dialog\AnalyzeDialogAction;
use App\Core\Http\Controllers\ApiController;
use App\Http\Requests\Dialog\AnalyzeDialogRequest;
use App\Http\Requests\Dialog\IndexDialogRequest;
use App\Http\Requests\Dialog\ShowDialogRequest;
use App\Http\Resources\DialogCollectionResource;
use App\Http\Resources\DialogEventResource;
use App\Http\Resources\DialogResource;
use App\Repositories\DialogRepository;
use App\Repositories\Queries\DialogQuery;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

class DialogController extends ApiController
{
    public function __construct(
        private readonly DialogRepository $repository,
        private readonly AnalyzeDialogAction $analyzeAction,
    ) {
    }

    #[OA\Get(
        path: '/v1/dialogs',
        summary: 'Список диалогов',
        description: 'Менеджер видит только свои диалоги: скоуп применяется в репозитории, отдельного фильтра для этого не нужно.',
        tags: ['Диалоги'],
        parameters: [
            new OA\Parameter(name: 'include[]', in: 'query', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'string', enum: DialogQuery::RELATIONS))),
            new OA\Parameter(name: 'page', in: 'query', schema: new OA\Schema(type: 'integer', example: 1)),
            new OA\Parameter(name: 'perPage', in: 'query', schema: new OA\Schema(type: 'integer', example: 10)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/DialogCollectionResource')),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 422, description: 'Ошибка валидации'),
        ],
    )]
    public function index(IndexDialogRequest $request): DialogCollectionResource
    {
        return new DialogCollectionResource(
            $this->repository->index(new DialogQuery($request->toDto()))
        );
    }

    #[OA\Get(
        path: '/v1/dialogs/{id}',
        summary: 'Карточка диалога',
        description: 'Чужой для менеджера диалог отдаёт 404: скоуп репозитория не подтверждает существование чужих данных.',
        tags: ['Диалоги'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'include[]', in: 'query', schema: new OA\Schema(type: 'array', items: new OA\Items(type: 'string', enum: DialogQuery::RELATIONS))),
        ],
        responses: [
            new OA\Response(response: 200, description: 'OK', content: new OA\JsonContent(ref: '#/components/schemas/DialogResource')),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 404, description: 'Диалог не найден'),
        ],
    )]
    public function show(ShowDialogRequest $request, int $id): DialogResource
    {
        return new DialogResource(
            $this->repository->show($id, new DialogQuery($request->toDto()))
        );
    }

    #[OA\Post(
        path: '/v1/dialogs/{id}/analyze',
        summary: 'Переанализ диалога',
        description: 'Полностью пересобирает события диалога по текущему набору включённых правил. Только администратор.',
        tags: ['Диалоги'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Найденные события',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/DialogEventResource')),
                    ],
                    type: 'object',
                ),
            ),
            new OA\Response(response: 401, description: 'Не аутентифицирован'),
            new OA\Response(response: 403, description: 'Доступ запрещён'),
            new OA\Response(response: 404, description: 'Диалог не найден'),
        ],
    )]
    public function analyze(AnalyzeDialogRequest $request, int $id): AnonymousResourceCollection
    {
        return DialogEventResource::collection($this->analyzeAction->do($id));
    }
}
