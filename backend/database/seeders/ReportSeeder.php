<?php

namespace Database\Seeders;

use App\Models\Municipality;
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
        $municipality = Municipality::firstOrFail();

        $users = User::factory()->count(2)->create(['municipality_id' => $municipality->id]);

        Report::factory()->count(5)->create([
            'reporter_id' => $users[0]->id,
            'reported_user_id' => $users[1]->id,
        ]);
    }
}
