<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\DialogController;
use App\Http\Controllers\Api\V1\RuleController;
use App\Http\Controllers\Api\V1\RuleHandlerController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::prefix('auth')->group(function (): void {
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth')->group(function (): void {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('me', [AuthController::class, 'me']);
        });
    });

    Route::middleware('auth')->group(function (): void {
        Route::get('dialogs', [DialogController::class, 'index']);
        Route::get('dialogs/{id}', [DialogController::class, 'show'])->whereNumber('id');
        Route::post('dialogs/{id}/analyze', [DialogController::class, 'analyze'])->whereNumber('id');

        Route::get('rule-handlers', [RuleHandlerController::class, 'index']);
        Route::apiResource('rules', RuleController::class);
    });
});
