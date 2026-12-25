<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PROVISIONAL: las plantas de «Mi jardín». La completa T11 y su API es T20.
     */
    public function up(): void
    {
        Schema::create('plantas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('nombre', 60);
            $table->string('especie', 120);
            // Dentro del disco «public»: plantas/xxxx.webp
            $table->string('foto');
            $table->timestamps();
            // Borrado lógico: las propuestas ya cerradas siguen mostrando la planta
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantas');
    }
};
