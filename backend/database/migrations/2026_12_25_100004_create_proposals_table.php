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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->restrictOnDelete();
            $table->foreignId('proposer_id')->constrained('users')->restrictOnDelete();
            // Se ofrece a cambio una cosa u otra, nunca las dos
            $table->foreignId('offered_plant_id')->nullable()->constrained('plants')->restrictOnDelete();
            $table->foreignId('offered_listing_id')->nullable()->constrained('listings')->restrictOnDelete();
            $table->string('message', 500)->nullable();
            // Sin UNIQUE de listing y proponente: tras un rechazo se puede volver a proponer
            $table->string('status', 20)->default('pendiente');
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
            $table->index(['listing_id', 'status']);
            $table->index(['proposer_id', 'status']);
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
