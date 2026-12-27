<?php

namespace Database\Factories;

use App\Enums\ListingFormat;
use App\Enums\ListingType;
use App\Models\Listing;
use App\Models\PlantType;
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
            'plant_type_id' => PlantType::factory(),
            'type' => ListingType::Offer,
            'format' => ListingFormat::Cutting,
            'species' => 'Monstera deliciosa',
            'description' => 'Esqueje enraizado en agua, con dos hojas.',
        ];
    }
}
