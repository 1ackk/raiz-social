<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Valoraciones que se dejan las dos partes de un intercambio completado (HU-09).
     */
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('propuestas')->restrictOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            // La otra parte. Se guarda para calcular su reputación con una consulta sencilla
            $table->foreignId('rated_user_id')->constrained('users')->restrictOnDelete();
            // De 1 a 5: lo valida la API
            $table->unsignedTinyInteger('stars');
            $table->string('comment', 500)->nullable();
            $table->timestamps();

            // Cada parte valora una sola vez cada intercambio
            $table->unique(['proposal_id', 'author_id']);
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
