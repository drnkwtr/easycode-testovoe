<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('dialogs', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('manager_id')->comment('Менеджер')->constrained('users')->restrictOnDelete();
            $table->foreignId('client_id')->comment('Клиент')->constrained()->cascadeOnDelete();
            $table->string('outcome', 32)->comment('Итог: purchased, not_purchased, in_progress');
            $table->timestampTz('started_at')->comment('Время первого сообщения');
            $table->timestampTz('last_message_at')->comment('Время последнего сообщения');
            $table->unsignedInteger('messages_count')->comment('Количество сообщений в диалоге');
            $table->timestampTz('analyzed_at')->nullable()->comment('Время последнего прогона анализа');
            $table->timestamps();

            $table->index(['manager_id', 'last_message_at']);
            $table->index('last_message_at');
            $table->index('client_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dialogs');
    }
};
