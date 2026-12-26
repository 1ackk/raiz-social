<?php

namespace Database\Seeders;

use App\Models\Municipio;
use App\Models\Propuesta;
use App\Models\Rating;
use App\Models\TipoPlanta;
use Illuminate\Database\Seeder;

/**
 * Valoraciones de prueba. Necesita los datos de referencia: hay que cargar antes DatabaseSeeder.
 */
class RatingSeeder extends Seeder
{
    /**
     * Tres intercambios completados, valorados por las dos partes.
     */
    public function run(): void
    {
        // recycle() aprovecha un municipio y un tipo reales, en lugar de inventar otros
        $propuestas = Propuesta::factory()
            ->count(3)
            ->completada()
            ->recycle([Municipio::firstOrFail(), TipoPlanta::firstOrFail()])
            ->create();

        foreach ($propuestas as $propuesta) {
            Rating::factory()->create(['proposal_id' => $propuesta->id]);
            Rating::factory()->delPropietario()->create(['proposal_id' => $propuesta->id]);
        }
    }
}
