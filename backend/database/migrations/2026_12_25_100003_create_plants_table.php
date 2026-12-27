<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Plantas de «Mi jardín» (HU-05).
     */
    public function up(): void
    {
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('name', 60);
            $table->string('species', 120);
            // Dentro del disco «public»: plantas/xxxx.webp
            $table->string('photo');
            $table->timestamps();
            // Borrado lógico: las propuestas ya cerradas siguen mostrando la planta
            $table->softDeletes();
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
