<?php

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\ProposalStatus;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\Plant;
use App\Models\Proposal;
use App\Models\User;
use Database\Seeders\InvasiveSpeciesSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->user = User::factory()->create();
    $this->listing = Listing::factory()->has(ListingPhoto::factory(), 'photos')->create();
    $this->plant = Plant::factory()->create(['user_id' => $this->user->id]);
    $this->path = "/api/listings/{$this->listing->id}/proposals";
});

test('propone un intercambio con una planta de su jardín', function () {
    $response = $this->actingAs($this->user)
        ->postJson($this->path, ['offered_plant_id' => $this->plant->id, 'message' => '¿Te interesa?'])
        ->assertCreated();

    $proposal = Proposal::sole();
    $person = fn (User $user) => [
        'id' => $user->id,
        'name' => $user->name,
        'photo_url' => null,
        'reputation' => ['average' => null, 'completed_exchanges' => 0],
    ];

    $response->assertExactJson(['data' => [
        'id' => $proposal->id,
        'status' => 'pending',
        'message' => '¿Te interesa?',
        'listing' => [
            'id' => $this->listing->id,
            'type' => 'offer',
            'format' => 'cutting',
            'species' => 'Monstera deliciosa',
            'photo_url' => Storage::disk('public')->url('listings/example.webp'),
            'status' => 'active',
        ],
        'offered' => [
            'source' => 'plant',
            'id' => $this->plant->id,
            'species' => 'Epipremnum aureum',
            'photo_url' => Storage::disk('public')->url('plants/example.webp'),
        ],
        'owner' => $person($this->listing->user),
        'proposer' => $person($this->user),
        'confirmations' => ['owner' => false, 'proposer' => false],
        'can_rate' => false,
        'my_rating' => null,
        'unread_messages' => 0,
        'created_at' => $proposal->created_at->toJSON(),
        'accepted_at' => null,
        'completed_at' => null,
        'cancelled_at' => null,
        'cancelled_by_id' => null,
    ]]);
});

test('propone un intercambio con un listing suyo y sin mensaje', function () {
    $offered = Listing::factory()->for($this->user, 'user')->has(ListingPhoto::factory(), 'photos')->create(['species' => 'Hedera helix']);

    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_listing_id' => $offered->id])
        ->assertCreated()
        ->assertJsonPath('data.message', null)
        ->assertJsonPath('data.offered', [
            'source' => 'listing',
            'id' => $offered->id,
            'species' => 'Hedera helix',
            'photo_url' => Storage::disk('public')->url('listings/example.webp'),
        ]);
});

test('hay que ofrecer una planta o un listing, y solo una cosa', function () {
    $this->actingAs($this->user)
        ->postJson($this->path, ['message' => 'Hola'])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['offered_plant_id', 'offered_listing_id']);

    $offered = Listing::factory()->for($this->user, 'user')->create();

    $this->postJson($this->path, ['offered_plant_id' => $this->plant->id, 'offered_listing_id' => $offered->id])
        ->assertUnprocessable()
        ->assertJsonPath('message', fn (string $message) => str_starts_with($message, 'Ofrece una planta o un listing, no las dos cosas.'));

    // El campo que no se usa puede llegar vacío
    $this->postJson($this->path, ['offered_plant_id' => $this->plant->id, 'offered_listing_id' => null])->assertCreated();
});

test('no se puede ofrecer una planta de otra persona ni una borrada', function () {
    $foreign = Plant::factory()->create();
    $this->plant->delete();

    foreach ([$foreign, $this->plant] as $plant) {
        $this->actingAs($this->user)
            ->postJson($this->path, ['offered_plant_id' => $plant->id])
            ->assertUnprocessable()
            ->assertOnlyJsonValidationErrors(['offered_plant_id' => 'Elige una planta de tu jardín.']);
    }
});

test('solo se puede ofrecer un listing propio, activo y de ofrezco', function (Closure $data) {
    $offered = Listing::factory()->create(['user_id' => $this->user->id, ...$data()]);

    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_listing_id' => $offered->id])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors('offered_listing_id');
})->with([
    'de otra persona' => [fn () => ['user_id' => User::factory()]],
    'reservado' => [fn () => ['status' => ListingStatus::Reserved]],
    'de busco' => [fn () => ['type' => ListingType::Wanted]],
]);

test('no se puede ofrecer una planta invasora', function () {
    $this->seed(InvasiveSpeciesSeeder::class);
    $this->plant->update(['species' => 'Ailanthus altissima']);

    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_plant_id' => $this->plant->id])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['offered_plant_id' => 'especies exóticas invasoras']);

    expect(Proposal::count())->toBe(0);
});

test('el mensaje tiene 500 caracteres como máximo', function () {
    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_plant_id' => $this->plant->id, 'message' => str_repeat('a', 501)])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors('message');
});

test('no se puede proponer en un listing propio', function () {
    $this->actingAs($this->listing->user)
        ->postJson($this->path, [])
        ->assertForbidden()
        ->assertJsonPath('message', 'No puedes proponerte un intercambio a ti mismo.');
});

test('no se puede proponer en el listing de una cuenta suspendida', function () {
    $this->listing->user->forceFill(['suspended_at' => now()])->save();

    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_plant_id' => $this->plant->id])
        ->assertNotFound();
});

test('avisa si el listing ya no está disponible', function (ListingStatus $status) {
    $this->listing->forceFill(['status' => $status])->save();

    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_plant_id' => $this->plant->id])
        ->assertConflict()
        ->assertExactJson(['message' => 'Este listing ya no está disponible.', 'code' => 'listing_not_available']);
})->with([ListingStatus::Reserved, ListingStatus::Completed, ListingStatus::Withdrawn]);

test('no deja tener dos propuestas pendientes para el mismo listing y enlaza la existente', function () {
    $existing = Proposal::factory()->for($this->listing)->create(['proposer_id' => $this->user->id]);

    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_plant_id' => $this->plant->id])
        ->assertConflict()
        ->assertExactJson([
            'message' => 'Ya tienes una propuesta pendiente para este listing.',
            'code' => 'duplicate_proposal',
            'proposal_id' => $existing->id,
        ]);

    expect(Proposal::count())->toBe(1);
});

test('se puede proponer si la pendiente es de otra persona o la mía se rechazó', function () {
    Proposal::factory()->for($this->listing)->create();
    Proposal::factory()->for($this->listing)->create([
        'proposer_id' => $this->user->id,
        'status' => ProposalStatus::Rejected,
    ]);

    $this->actingAs($this->user)
        ->postJson($this->path, ['offered_plant_id' => $this->plant->id])
        ->assertCreated();
});

test('las rutas de propuestas necesitan sesión', function () {
    $proposal = Proposal::factory()->create();

    $this->postJson($this->path, [])->assertUnauthorized();
    $this->getJson('/api/proposals')->assertUnauthorized();
    $this->getJson("/api/proposals/{$proposal->id}")->assertUnauthorized();
});

test('lista mis propuestas por bandeja, de la más reciente a la más antigua', function () {
    $sent = Proposal::factory()->create(['proposer_id' => $this->user->id, 'created_at' => now()->subDay()]);
    $received = Proposal::factory()->for(Listing::factory()->for($this->user, 'user'))->create();
    Proposal::factory()->create();

    $this->actingAs($this->user);

    $this->getJson('/api/proposals')->assertOk()->assertJsonPath('data.*.id', [$received->id, $sent->id]);
    $this->getJson('/api/proposals?box=sent')->assertOk()->assertJsonPath('data.*.id', [$sent->id]);
    $this->getJson('/api/proposals?box=received')->assertOk()->assertJsonPath('data.*.id', [$received->id]);
});

test('filtra mis propuestas por estado sin mezclar las de otros', function () {
    $mine = Proposal::factory()->create(['proposer_id' => $this->user->id, 'status' => ProposalStatus::Rejected]);
    Proposal::factory()->create(['proposer_id' => $this->user->id]);
    Proposal::factory()->create(['status' => ProposalStatus::Rejected]);

    $this->actingAs($this->user)
        ->getJson('/api/proposals?status=rejected')
        ->assertOk()
        ->assertJsonPath('data.*.id', [$mine->id]);

    $this->getJson('/api/proposals?box=unknown&status=unknown')
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['box', 'status']);
});

test('solo las dos partes pueden ver una propuesta', function () {
    $proposal = Proposal::factory()->for($this->listing)->create();

    foreach ([$proposal->proposer, $this->listing->user] as $party) {
        $this->actingAs($party)->getJson("/api/proposals/{$proposal->id}")->assertOk()->assertJsonPath('data.id', $proposal->id);
    }

    $this->actingAs($this->user)
        ->getJson("/api/proposals/{$proposal->id}")
        ->assertForbidden()
        ->assertJsonPath('message', 'Esta propuesta no es tuya.');
});

test('la propuesta sigue mostrando una planta borrada después', function () {
    $proposal = Proposal::factory()->create(['proposer_id' => $this->user->id, 'offered_plant_id' => $this->plant->id]);
    $this->plant->delete();

    $this->actingAs($this->user)
        ->getJson("/api/proposals/{$proposal->id}")
        ->assertOk()
        ->assertJsonPath('data.offered.id', $this->plant->id);
});
