<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reportes de listings, usuarios y mensajes, con su resolución (HU-12 y HU-13).
     */
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->restrictOnDelete();
            $table->string('reported_type', 20);
            // Sin clave foránea: puede ser un listing, un usuario o un mensaje
            $table->unsignedBigInteger('reported_id');
            // La persona responsable, para consultar su historial sin buscar en tres tablas
            $table->foreignId('reported_user_id')->constrained('users')->restrictOnDelete();
            $table->string('reason', 30);
            $table->string('details', 500)->nullable();
            $table->string('status', 20)->default('pendiente');
            // Resolución: sin valor mientras está pendiente
            $table->string('action', 20)->nullable();
            $table->string('resolution_note', 1000)->nullable();
            $table->foreignId('moderator_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            // Panel de moderación: los pendientes, del más antiguo al más reciente
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
