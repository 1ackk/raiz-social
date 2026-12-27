<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Listings «ofrezco» o «busco» y sus fotos (HU-03 y HU-04).
     */
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            // El municipio es el de quien publica, por eso no está aquí
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tipo_planta_id')->constrained('tipos_planta')->restrictOnDelete();
            $table->string('tipo', 20);
            $table->string('formato', 20);
            $table->string('especie', 120);
            $table->text('descripcion');
            $table->string('estado', 20)->default('activo');
            $table->timestamps();

            // Explorar: los activos, del más reciente al más antiguo
            $table->index(['estado', 'created_at']);
        });

        Schema::create('fotos_listing', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->cascadeOnDelete();
            // Dentro del disco «public»: listings/xxxx.webp
            $table->string('ruta');
            $table->timestamps();
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos_listing');
        Schema::dropIfExists('listings');
    }
};
