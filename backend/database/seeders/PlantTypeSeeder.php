<?php

namespace Database\Seeders;

use App\Models\PlantType;
use Illuminate\Database\Seeder;

/**
 * Tipos de planta, del más específico al más general. Si una planta encaja en
 * varios, vale el primero. El orden importa: es el que devuelve la API.
 */
class PlantTypeSeeder extends Seeder
{
    private const array TYPES = [
        'Acuáticas', 'Cactus y suculentas', 'Aromáticas', 'Huerto y frutales',
        'Árboles y arbustos', 'Plantas de flor', 'Plantas de hoja', 'Otras',
    ];

    public function run(): void
    {
        foreach (self::TYPES as $name) {
            PlantType::firstOrCreate(['name' => $name]);
        }
    }
}
