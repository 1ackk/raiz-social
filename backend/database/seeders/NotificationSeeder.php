<?php

namespace Database\Seeders;

use App\Models\Municipio;
use App\Models\Propuesta;
use App\Models\TipoPlanta;
use Database\Factories\NotificationFactory;
use Illuminate\Database\Seeder;

/**
 * Avisos de prueba. Necesita los datos de referencia: hay que cargar antes DatabaseSeeder.
 */
class NotificationSeeder extends Seeder
{
    /**
     * Dos avisos para el dueño de un listing: uno leído y otro sin leer.
     */
    public function run(): void
    {
        // recycle() aprovecha un municipio y un tipo reales, en lugar de inventar otros
        $propuesta = Propuesta::factory()
            ->recycle([Municipio::firstOrFail(), TipoPlanta::firstOrFail()])
            ->create();

        $propietario = $propuesta->listing->usuario;

        NotificationFactory::new()->leida()->create([
            'type' => 'aviso_moderacion',
            'notifiable_id' => $propietario->id,
            'data' => ['texto' => 'Revisa la descripción de tu listing.', 'propuesta_id' => null],
        ]);
        NotificationFactory::new()->create([
            'notifiable_id' => $propietario->id,
            'data' => [
                'texto' => "{$propuesta->proponente->nombre} te propone un intercambio por tu {$propuesta->listing->especie}.",
                'propuesta_id' => $propuesta->id,
            ],
        ]);
    }
}
