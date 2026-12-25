<?php

namespace Database\Factories;

use App\Models\Planta;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Planta>
 */
class PlantaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nombre' => 'La del salón',
            'especie' => 'Epipremnum aureum',
            'foto' => 'plantas/prueba.webp',
        ];
    }
}
