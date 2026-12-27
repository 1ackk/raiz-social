<?php

namespace Database\Seeders;

use App\Models\Municipality;
use App\Models\PlantType;
use App\Models\Proposal;
use App\Models\Rating;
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
        $proposals = Proposal::factory()
            ->count(3)
            ->completed()
            ->recycle([Municipality::firstOrFail(), PlantType::firstOrFail()])
            ->create();

        foreach ($proposals as $proposal) {
            Rating::factory()->create(['proposal_id' => $proposal->id]);
            Rating::factory()->fromOwner()->create(['proposal_id' => $proposal->id]);
        }
    }
}
