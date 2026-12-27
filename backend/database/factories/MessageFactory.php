<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\Proposal;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Un mensaje sin leer de quien propuso.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'proposal_id' => Proposal::factory(),
            // El autor sale de la propuesta, para que sea siempre una de sus dos partes
            'author_id' => fn (array $data) => $this->proposal($data)->proposer_id,
            'body' => '¿Quedamos el sábado por la mañana?',
        ];
    }

    /**
     * Lo envía el dueño del listing.
     */
    public function fromOwner(): static
    {
        return $this->state(fn (array $attributes) => [
            'author_id' => fn (array $data) => $this->proposal($data)->listing->user_id,
        ]);
    }

    /**
     * La otra parte ya lo ha leído.
     */
    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
        ]);
    }

    /**
     * Lo ha retirado un moderador.
     */
    public function removed(): static
    {
        return $this->state(fn (array $attributes) => [
            'removed_at' => now(),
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
