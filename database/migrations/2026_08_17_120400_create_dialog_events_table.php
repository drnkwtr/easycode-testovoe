<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('dialog_events', static function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dialog_id')->comment('Диалог')->constrained()->cascadeOnDelete();
            $table->foreignId('analysis_rule_id')->nullable()->comment('Правило')->constrained()->nullOnDelete();
            $table->string('rule_code', 64)->comment('Код правила');
            $table->string('type', 64)->comment('Тип события');
            $table->string('severity', 16)->comment('Критичность');
            $table->string('title')->comment('Заголовок');
            $table->jsonb('details')->comment('Детали');
            $table->timestampTz('detected_at')->comment('Время обнаружения');
            $table->timestamps();

            $table->index('dialog_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dialog_events');
    }
};
