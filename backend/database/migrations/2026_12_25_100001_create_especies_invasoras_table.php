<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PROVISIONAL: la completan T11 y T13.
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
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('especies_invasoras');
    }
};
