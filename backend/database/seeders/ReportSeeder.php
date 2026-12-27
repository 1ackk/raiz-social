<?php

namespace Database\Seeders;

use App\Models\Municipio;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Reportes de prueba. Necesita los municipios: hay que cargar antes DatabaseSeeder.
 */
class ReportSeeder extends Seeder
{
    /**
     * Cinco reportes de una persona sobre otra.
     */
    public function run(): void
    {
        // Un municipio real, para no crear otros inventados
        $municipio = Municipio::firstOrFail();

        $usuarios = User::factory()->count(2)->create(['municipio_id' => $municipio->id]);

        Report::factory()->count(5)->create([
            'reporter_id' => $usuarios[0]->id,
            'reported_user_id' => $usuarios[1]->id,
        ]);
    }
}
