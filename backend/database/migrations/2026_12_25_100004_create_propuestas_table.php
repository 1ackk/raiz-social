<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Propuestas de intercambio y, si se aceptan, el propio intercambio (HU-06 a HU-08).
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
            // Fechas de cada paso: sin valor mientras no ocurre
            $table->timestamp('accepted_at')->nullable();
            // Doble confirmación: el dueño del listing y quien propuso
            $table->timestamp('owner_confirmed_at')->nullable();
            $table->timestamp('proposer_confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();

            // «Mis intercambios»: las recibidas y las enviadas, por estado
            $table->index(['listing_id', 'estado']);
            $table->index(['proponente_id', 'estado']);
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('propuestas');
    }
};
