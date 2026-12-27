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
            $table->foreignId('plant_type_id')->constrained('plant_types')->restrictOnDelete();
            $table->string('type', 20);
            $table->string('format', 20);
            $table->string('species', 120);
            $table->text('description');
            $table->string('status', 20)->default('activo');
            $table->timestamps();

            // Explorar: los activos, del más reciente al más antiguo
            $table->index(['status', 'created_at']);
        });

        Schema::create('listing_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->cascadeOnDelete();
            // Dentro del disco «public»: listings/xxxx.webp
            $table->string('path');
            $table->timestamps();
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_photos');
        Schema::dropIfExists('listings');
    }
};
