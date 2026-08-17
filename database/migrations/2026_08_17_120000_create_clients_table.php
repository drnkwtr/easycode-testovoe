<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('clients', static function (Blueprint $table): void {
            $table->id();
            $table->string('name')->comment('Имя клиента или название компании');
            $table->string('phone', 32)->nullable()->comment('Телефон');
            $table->string('email')->nullable()->comment('E-mail');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
