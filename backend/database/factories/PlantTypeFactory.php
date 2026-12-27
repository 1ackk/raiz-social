<?php

namespace Database\Factories;

use App\Models\PlantType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlantType>
 */
class PlantTypeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->numerify('Tipo ####'),
        ];
    }
}
