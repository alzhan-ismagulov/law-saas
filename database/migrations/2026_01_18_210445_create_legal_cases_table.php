<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Добавляем проверку, чтобы не было ошибки "Table already exists"
        if (!Schema::hasTable('legal_cases')) {
            Schema::create('legal_cases', function (Blueprint $table) {
                $table->id();

                // Явно указываем таблицы для связей, чтобы избежать путаницы
                $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

                $table->foreignId('case_type_id')->constrained('case_types')->onDelete('restrict');

                $table->string('title');
                $table->string('case_number')->nullable();
                $table->string('client_name');
                $table->text('description')->nullable();

                // Используем string вместо enum для большей гибкости в будущем
                $table->string('type')->default('civil'); // civil, criminal, administrative
                $table->string('status')->default('active'); // active, closed, archived

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_cases');
    }
};
