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
        Schema::create('especies_invasoras', function (Blueprint $table) {
            $table->id();
            // Una especie («Ailanthus altissima») o un género entero («Azolla»)
            $table->string('nombre_cientifico', 120)->unique();
            // Listas de nombres. En las de un género, «excepciones» son sus especies permitidas
            $table->json('sinonimos');
            $table->json('nombres_comunes');
            $table->json('excepciones');
            $table->timestamps();
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('especies_invasoras');
    }
};
