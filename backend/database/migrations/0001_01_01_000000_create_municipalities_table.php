<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Municipios, para filtrar por zona sin guardar direcciones (HU-01 y HU-04).
     *
     * Va antes que la de usuarios, que la referencia.
     */
    public function up(): void
    {
        Schema::create('municipalities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            // El nombre sin tildes ni mayúsculas, para el autocompletado
            $table->string('search_name', 100)->index();
            $table->string('province', 60);
            $table->timestamps();

            $table->unique(['name', 'province']);
        });
    }

    /**
     * Deshace la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('municipalities');
    }
};
