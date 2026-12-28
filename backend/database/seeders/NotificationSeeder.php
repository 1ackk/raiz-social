<?php

namespace Database\Seeders;

use App\Models\Municipality;
use App\Models\PlantType;
use App\Models\Proposal;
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
        $proposal = Proposal::factory()
            ->recycle([Municipality::firstOrFail(), PlantType::firstOrFail()])
            ->create();

        $owner = $proposal->listing->user;

        NotificationFactory::new()->read()->create([
            'type' => 'moderation_notice',
            'notifiable_id' => $owner->id,
            'data' => ['text' => 'Revisa la descripción de tu listing.', 'proposal_id' => null],
        ]);
        NotificationFactory::new()->create([
            'notifiable_id' => $owner->id,
            'data' => [
                'text' => "{$proposal->proposer->name} te propone un intercambio por tu {$proposal->listing->species}.",
                'proposal_id' => $proposal->id,
            ],
        ]);
    }
}
