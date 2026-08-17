<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('users', static function (Blueprint $table): void {
            $table->id();
            $table->string('username')->unique()->comment('Логин пользователя');
            $table->string('email')->unique()->comment('E-mail');
            $table->string('password')->comment('Пароль');
            $table->string('firstname')->comment('Имя');
            $table->string('lastname')->comment('Фамилия');
            $table->foreignId('role_id')->comment('Роль пользователя')->constrained()->restrictOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
