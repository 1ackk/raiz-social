<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\Propuesta;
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
            'proposal_id' => Propuesta::factory(),
            // El autor sale de la propuesta, para que sea siempre una de sus dos partes
            'author_id' => fn (array $datos) => $this->propuesta($datos)->proponente_id,
            'body' => '¿Quedamos el sábado por la mañana?',
        ];
    }

    /**
     * Lo envía el dueño del listing.
     */
    public function delPropietario(): static
    {
        return $this->state(fn (array $attributes) => [
            'author_id' => fn (array $datos) => $this->propuesta($datos)->listing->user_id,
        ]);
    }

    /**
     * La otra parte ya lo ha leído.
     */
    public function leido(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
        ]);
    }

    /**
     * Lo ha retirado un moderador.
     */
    public function retirado(): static
    {
        return $this->state(fn (array $attributes) => [
            'removed_at' => now(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $datos
     */
    private function propuesta(array $datos): Propuesta
    {
        return Propuesta::query()->whereKey($datos['proposal_id'])->sole();
    }
}
