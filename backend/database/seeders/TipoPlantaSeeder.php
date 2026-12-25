<?php

namespace Database\Seeders;

use App\Models\TipoPlanta;
use Illuminate\Database\Seeder;

/**
 * PROVISIONAL: los valores definitivos los fija T13.
 */
class TipoPlantaSeeder extends Seeder
{
    private const array TIPOS = [
        'Interior', 'Cactus y suculentas', 'Exterior y jardín', 'Aromáticas',
        'Huerto', 'Árboles y arbustos', 'Acuáticas',
    ];

    public function run(): void
    {
        foreach (self::TIPOS as $nombre) {
            TipoPlanta::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
