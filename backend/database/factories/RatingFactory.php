<?php

namespace Database\Factories;

use App\Models\Propuesta;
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
            'proposal_id' => Propuesta::factory()->completada(),
            // Las dos personas salen de la propuesta, para que sean siempre sus dos partes
            'author_id' => fn (array $datos) => $this->propuesta($datos)->proponente_id,
            'rated_user_id' => fn (array $datos) => $this->propuesta($datos)->listing->user_id,
            'stars' => fake()->numberBetween(1, 5),
            'comment' => 'Puntual y la planta estaba perfecta.',
        ];
    }

    /**
     * Al revés: el dueño del listing valora a quien propuso.
     */
    public function delPropietario(): static
    {
        return $this->state(fn (array $attributes) => [
            'author_id' => fn (array $datos) => $this->propuesta($datos)->listing->user_id,
            'rated_user_id' => fn (array $datos) => $this->propuesta($datos)->proponente_id,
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
