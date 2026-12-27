<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Catálogo de especies invasoras (RD 630/2013), que no se pueden intercambiar.
     *
     * No tiene claves foráneas: se consulta por nombre, porque la especie es texto libre.
     */
    public function up(): void
    {
        Schema::create('invasive_species', function (Blueprint $table) {
            $table->id();
            // Una especie («Ailanthus altissima») o un género entero («Azolla»)
            $table->string('scientific_name', 120)->unique();
            // Listas de nombres. En las de un género, «exceptions» son sus especies permitidas
            $table->json('synonyms');
            $table->json('common_names');
            $table->json('exceptions');
            $table->timestamps();
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('invasive_species');
    }
};
