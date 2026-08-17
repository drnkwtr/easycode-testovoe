<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('dialog_event_message', static function (Blueprint $table): void {
            $table->foreignId('dialog_event_id')->comment('Событие')->constrained()->cascadeOnDelete();
            $table->foreignId('message_id')->comment('Сообщение-причина')->constrained()->cascadeOnDelete();
            $table->string('role', 16)->comment('Роль сообщения');

            $table->primary(['dialog_event_id', 'message_id']);
            $table->index('message_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dialog_event_message');
    }
};
