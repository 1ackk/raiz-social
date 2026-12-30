<?php

namespace Database\Seeders;

use App\Models\Municipality;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Los 8132 municipios de España a 1 de enero de 2026, según el INE.
 */
class MunicipalitySeeder extends Seeder
{
    /**
     * Se insertan en bloques: de uno en uno serían miles de consultas.
     */
    public function run(): void
    {
        File::lines(database_path('data/municipalities.csv'))
            ->filter()
            ->map(function (string $line): array {
                [$name, $province] = explode(';', $line);

                // upsert() no pasa por el modelo, así que search_name se calcula aquí
                return ['name' => $name, 'province' => $province, 'search_name' => Municipality::normalize($name)];
            })
            ->chunk(1000)
            ->each(fn ($rows) => Municipality::upsert($rows->values()->all(), ['name', 'province'], ['search_name']));
    }
}
