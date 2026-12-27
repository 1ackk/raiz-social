<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mensajes del chat entre las dos partes de una propuesta (HU-14).
     *
     * No hay tabla de conversaciones: cada propuesta tiene una sola.
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('propuestas')->restrictOnDelete();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete();
            // Máximo 1000 caracteres: lo valida la API
            $table->text('body');
            // Cuándo lo leyó la otra parte
            $table->timestamp('read_at')->nullable();
            // Con fecha, un moderador lo ha retirado y su texto no se muestra (HU-13)
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();

            // La conversación se carga por bloques, a partir de un mensaje
            $table->index(['proposal_id', 'id']);
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
