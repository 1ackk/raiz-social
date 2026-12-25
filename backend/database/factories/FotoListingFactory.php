<?php

namespace Database\Factories;

use App\Models\FotoListing;
use App\Models\Listing;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FotoListing>
 */
class FotoListingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'listing_id' => Listing::factory(),
            'ruta' => 'listings/prueba.webp',
        ];
    }
}
