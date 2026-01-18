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
    Schema::table('companies', function (Blueprint $table) {
        // $table->string('bin', 12)->unique()->after('name');
        // $table->foreignId('region_id')->nullable()->constrained();
        $table->string('legal_address')->nullable();
        $table->string('actual_address')->nullable();
        // $table->json('phones')->nullable(); // Массив телефонов
        // $table->string('email')->nullable();
    });

    Schema::table('users', function (Blueprint $table) {
        // $table->string('iin', 12)->nullable();
        // $table->foreignId('region_id')->nullable()->constrained();
        $table->string('actual_address')->nullable();
        // $table->json('phones')->nullable();
        $table->string('consultant_reg_number')->nullable(); // Палата юр. консультантов
        $table->string('lawyer_license')->nullable(); // Лицензия адвоката
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users_and_companies', function (Blueprint $table) {
            //
        });
    }
};
