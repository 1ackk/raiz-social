<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;

/**
 * El modelo es de Laravel y no tiene HasFactory, así que se usa con
 * NotificationFactory::new() en lugar de DatabaseNotification::factory().
 *
 * @extends Factory<DatabaseNotification>
 */
class NotificationFactory extends Factory
{
    protected $model = DatabaseNotification::class;

    /**
     * Un aviso sin leer.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => Str::uuid()->toString(),
            // Los tipos están en docs/api.md, apartado 10
            'type' => 'propuesta_recibida',
            'notifiable_type' => User::class,
            'notifiable_id' => User::factory(),
            'data' => [
                'texto' => 'Pablo Ruiz te propone un intercambio por tu Monstera deliciosa.',
                'propuesta_id' => null,
            ],
        ];
    }

    /**
     * El usuario ya lo ha leído.
     */
    public function leida(): static
    {
        return $this->state(fn (array $attributes) => [
            'read_at' => now(),
        ]);
    }
}
