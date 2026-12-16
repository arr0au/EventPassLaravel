<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('escanejador', function (Blueprint $table) {
            $table->string('QR_Personal', 64)->nullable()->unique()->after('Contrasenya');
        });

        DB::table('escanejador')->whereNull('QR_Personal')->pluck('id')->each(
            fn (int $id) => DB::table('escanejador')->where('id', $id)->update(['QR_Personal' => Str::random(64)])
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('escanejador', function (Blueprint $table) {
            $table->dropUnique(['QR_Personal']);
            $table->dropColumn('QR_Personal');
        });
    }
};
