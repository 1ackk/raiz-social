<?php

namespace Database\Factories;

use App\Enums\FormatoListing;
use App\Enums\TipoListing;
use App\Models\Listing;
use App\Models\TipoPlanta;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Listing>
 */
class ListingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'tipo_planta_id' => TipoPlanta::factory(),
            'tipo' => TipoListing::Ofrezco,
            'formato' => FormatoListing::Esqueje,
            'especie' => 'Monstera deliciosa',
            'descripcion' => 'Esqueje enraizado en agua, con dos hojas.',
        ];
    }
}
