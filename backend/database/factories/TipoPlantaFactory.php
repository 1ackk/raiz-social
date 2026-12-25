<?php

namespace Database\Factories;

use App\Models\TipoPlanta;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipoPlanta>
 */
class TipoPlantaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->unique()->numerify('Tipo ####'),
        ];
    }
}
