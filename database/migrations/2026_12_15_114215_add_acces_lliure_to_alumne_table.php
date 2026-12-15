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
        Schema::table('alumne', function (Blueprint $table) {
            $table->boolean('Acces_Lliure')->default(false)->after('GrupClasse');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('alumne', function (Blueprint $table) {
            $table->dropColumn('Acces_Lliure');
        });
    }
};
