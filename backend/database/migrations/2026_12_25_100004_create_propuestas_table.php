<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PROVISIONAL: solo tiene lo que necesita proponer (T26). La completa T11.
     */
    public function up(): void
    {
        Schema::create('propuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->restrictOnDelete();
            $table->foreignId('proponente_id')->constrained('users')->restrictOnDelete();
            // Se ofrece a cambio una cosa u otra, nunca las dos
            $table->foreignId('planta_ofrecida_id')->nullable()->constrained('plantas')->restrictOnDelete();
            $table->foreignId('listing_ofrecido_id')->nullable()->constrained('listings')->restrictOnDelete();
            $table->string('mensaje', 500)->nullable();
            // Sin UNIQUE de listing y proponente: tras un rechazo se puede volver a proponer
            $table->string('estado', 20)->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('propuestas');
    }
};
