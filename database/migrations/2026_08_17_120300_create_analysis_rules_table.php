<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('analysis_rules', static function (Blueprint $table): void {
            $table->id();
            $table->string('code', 64)->unique()->comment('Уникальный код');
            $table->string('name')->comment('Название правила');
            $table->text('description')->nullable()->comment('Описание');
            $table->string('handler', 64)->comment('Обработчик');
            $table->string('severity', 16)->comment('Критичность события');
            $table->boolean('is_enabled')->comment('Участвует ли правило в анализе');
            $table->jsonb('config')->comment('Параметры правила');
            $table->unsignedSmallInteger('sort_order')->comment('Порядок вывода в списке правил');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_rules');
    }
};
