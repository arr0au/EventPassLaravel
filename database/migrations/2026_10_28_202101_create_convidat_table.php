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
        Schema::create('convidat', function (Blueprint $table) {
            $table->id();
            $table->string("DNI_NIE", 9)->unique();
            $table->string("Nom", 32);
            $table->string("Cognom", 32);
            $table->string("Correu", 128);
            $table->string("QR_Personal", 256);
            $table->foreignId("alumne_id")
                ->constrained("alumne")
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->timestamps();           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('convidat');
    }
};
