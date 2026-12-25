<?php

namespace Database\Factories;

use App\Models\Listing;
use App\Models\Planta;
use App\Models\Propuesta;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Propuesta>
 */
class PropuestaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'proponente_id' => User::factory(),
            // La planta es siempre de quien propone
            'planta_ofrecida_id' => fn (array $datos) => Planta::factory()->create(['user_id' => $datos['proponente_id']])->id,
        ];
    }
}
