<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * PROVISIONAL: la completan T11 y T13. Va antes que la de usuarios, que la referencia.
     */
    public function up(): void
    {
        Schema::create('municipios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            // El nombre sin tildes ni mayúsculas, para el autocompletado
            $table->string('nombre_busqueda', 100)->index();
            $table->string('provincia', 60);
            $table->timestamps();

            $table->unique(['nombre', 'provincia']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('municipios');
    }
};
