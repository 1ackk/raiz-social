<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Municipio;
use App\Models\Propuesta;
use App\Models\TipoPlanta;
use Illuminate\Database\Seeder;

/**
 * Chat de prueba. Necesita los datos de referencia: hay que cargar antes DatabaseSeeder.
 */
class MessageSeeder extends Seeder
{
    /**
     * Una conversación de tres mensajes, con el último sin leer.
     */
    public function run(): void
    {
        // recycle() aprovecha un municipio y un tipo reales, en lugar de inventar otros
        $propuesta = Propuesta::factory()
            ->recycle([Municipio::firstOrFail(), TipoPlanta::firstOrFail()])
            ->create();

        Message::factory()->leido()->create([
            'proposal_id' => $propuesta->id,
            'body' => '¿Quedamos el sábado por la mañana?',
        ]);
        Message::factory()->delPropietario()->leido()->create([
            'proposal_id' => $propuesta->id,
            'body' => 'Perfecto. ¿A las once en la plaza?',
        ]);
        Message::factory()->create([
            'proposal_id' => $propuesta->id,
            'body' => 'Allí estaré con el esqueje.',
        ]);
    }
}
