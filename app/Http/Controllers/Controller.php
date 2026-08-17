<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    description: 'Внутренний сервис анализа диалогов менеджеров с клиентами: '
        .'просмотр переписок, автоматический поиск проблемных ситуаций по правилам и управление правилами.',
    title: 'EasyСode тестовое задание',
)]
#[OA\Server(url: '/api', description: 'API base URL')]
abstract class Controller
{
    //
}
