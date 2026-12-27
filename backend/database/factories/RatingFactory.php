<?php

namespace Database\Factories;

use App\Models\Proposal;
use App\Models\Rating;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rating>
 */
class RatingFactory extends Factory
{
    /**
     * Quien propuso valora al dueño del listing, tras completar el intercambio.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'proposal_id' => Proposal::factory()->completed(),
            // Las dos personas salen de la propuesta, para que sean siempre sus dos partes
            'author_id' => fn (array $data) => $this->proposal($data)->proposer_id,
            'rated_user_id' => fn (array $data) => $this->proposal($data)->listing->user_id,
            'stars' => fake()->numberBetween(1, 5),
            'comment' => 'Puntual y la planta estaba perfecta.',
        ];
    }

    /**
     * Al revés: el dueño del listing valora a quien propuso.
     */
    public function fromOwner(): static
    {
        return $this->state(fn (array $attributes) => [
            'author_id' => fn (array $data) => $this->proposal($data)->listing->user_id,
            'rated_user_id' => fn (array $data) => $this->proposal($data)->proposer_id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function proposal(array $data): Proposal
    {
        return Proposal::query()->whereKey($data['proposal_id'])->sole();
    }
}
