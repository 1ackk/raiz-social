<?php

namespace Database\Seeders;

use App\Models\PlantType;
use Illuminate\Database\Seeder;

/**
 * PROVISIONAL: los valores definitivos los fija T13.
 */
class PlantTypeSeeder extends Seeder
{
    private const array TYPES = [
        'Interior', 'Cactus y suculentas', 'Exterior y jardín', 'Aromáticas',
        'Huerto', 'Árboles y arbustos', 'Acuáticas',
    ];

    public function run(): void
    {
        foreach (self::TYPES as $name) {
            PlantType::firstOrCreate(['name' => $name]);
        }
    }
}
