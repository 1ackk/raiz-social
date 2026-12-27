<?php

namespace Database\Seeders;

use App\Models\Message;
use App\Models\Municipality;
use App\Models\PlantType;
use App\Models\Proposal;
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
        $proposal = Proposal::factory()
            ->recycle([Municipality::firstOrFail(), PlantType::firstOrFail()])
            ->create();

        Message::factory()->read()->create([
            'proposal_id' => $proposal->id,
            'body' => '¿Quedamos el sábado por la mañana?',
        ]);
        Message::factory()->fromOwner()->read()->create([
            'proposal_id' => $proposal->id,
            'body' => 'Perfecto. ¿A las once en la plaza?',
        ]);
        Message::factory()->create([
            'proposal_id' => $proposal->id,
            'body' => 'Allí estaré con el esqueje.',
        ]);
    }
}
