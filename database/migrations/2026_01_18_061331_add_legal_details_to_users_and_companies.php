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
        $table->string('bin', 12)->nullable()->after('name');
        $table->foreignId('region_id')->nullable()->constrained('regions');
        // $table->string('legal_address')->nullable();
        // $table->string('actual_address')->nullable();
        $table->json('phones')->nullable(); // Храним несколько телефонов в JSON
        $table->string('email')->nullable();
    });

    Schema::table('users', function (Blueprint $table) {
        $table->string('iin', 12)->nullable()->after('email');
        $table->foreignId('region_id')->nullable()->constrained('regions');
        // $table->string('actual_address')->nullable();
        $table->json('phones')->nullable();
        // $table->string('consultant_reg_number')->nullable(); // Номер в Палате
        // $table->string('lawyer_license')->nullable();       // Лицензия адвоката
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['region_id']);
        $table->dropColumn(['iin', 'region_id', 'actual_address', 'phones', 'consultant_reg_number', 'lawyer_license']);
    });

    Schema::table('companies', function (Blueprint $table) {
        $table->dropForeign(['region_id']);
        $table->dropColumn(['bin', 'region_id', 'legal_address', 'actual_address', 'phones', 'email']);
    });
}
};
