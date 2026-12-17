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
        Schema::table('matriculacio', function (Blueprint $table) {
            $table->boolean('Retard')->default(false)->after('Validacio_correcta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matriculacio', function (Blueprint $table) {
            $table->dropColumn('Retard');
        });
    }
};
