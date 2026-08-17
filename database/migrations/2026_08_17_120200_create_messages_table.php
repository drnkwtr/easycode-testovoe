<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('messages', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dialog_id')->comment('Диалог')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->comment('Порядковый номер сообщения в диалоге');
            $table->string('sender', 16)->comment('Автор: client, manager, system');
            $table->text('body')->comment('Текст сообщения');
            $table->timestampTz('sent_at')->comment('Время отправки');
            $table->unsignedInteger('response_time_seconds')->nullable()->comment('Время после предыдущего сообщения собеседника');
            $table->timestamps();

            $table->unique(['dialog_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
