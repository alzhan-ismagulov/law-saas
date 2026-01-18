<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Сначала создаем родительскую таблицу
        Schema::create('regions', function (Blueprint $table) {
            $table->id(); // Это создает Unsigned Big Integer
            $table->string('current_name');
            $table->timestamps();
        });

        // 2. Затем создаем дочернюю таблицу с историей
        Schema::create('region_names_history', function (Blueprint $table) {
            $table->id();
            // Проверьте эту строку:
            $table->foreignId('region_id')->constrained('regions')->onDelete('cascade');
            $table->string('name');
            $table->date('active_from');
            $table->date('active_to')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('region_names_history');
        Schema::dropIfExists('regions');
    }
};
