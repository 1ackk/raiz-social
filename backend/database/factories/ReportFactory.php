<?php

namespace Database\Factories;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Un reporte pendiente sobre un usuario.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reporter_id' => User::factory(),
            'reported_type' => 'user',
            'reported_user_id' => User::factory(),
            // Se reporta a un usuario, así que es el mismo id
            'reported_id' => fn (array $data) => $data['reported_user_id'],
            'reason' => fake()->randomElement(['spam', 'fraud', 'harassment', 'other']),
            'details' => 'Pide dinero a cambio de los esquejes.',
        ];
    }
}
