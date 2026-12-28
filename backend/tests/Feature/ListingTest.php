<?php

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\ProposalStatus;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\PlantType;
use App\Models\Proposal;
use App\Models\User;
use Database\Seeders\InvasiveSpeciesSeeder;
use Database\Seeders\PlantTypeSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->user = User::factory()->create();
    $this->payload = [
        'type' => 'offer',
        'format' => 'cutting',
        'species' => 'Monstera deliciosa',
        'plant_type_id' => PlantType::factory()->create()->id,
        'description' => 'Esqueje enraizado en agua, con dos hojas.',
        'photos' => [photo()],
    ];
});

function photo(int $kilobytes = 100): UploadedFile
{
    return UploadedFile::fake()->image('foto.jpg')->size($kilobytes);
}

test('publica un listing con sus fotos', function () {
    $response = $this->actingAs($this->user)
        ->postJson('/api/listings', [...$this->payload, 'photos' => [photo(), photo(5120)]])
        ->assertCreated();

    $listing = Listing::sole();
    [$first, $second] = $listing->photos;

    $response->assertExactJson(['data' => [
        'id' => $listing->id,
        'type' => 'offer',
        'format' => 'cutting',
        'species' => 'Monstera deliciosa',
        'plant_type' => ['id' => $listing->plantType->id, 'name' => $listing->plantType->name],
        'description' => 'Esqueje enraizado en agua, con dos hojas.',
        'photos' => [
            ['id' => $first->id, 'photo_url' => Storage::disk('public')->url($first->path)],
            ['id' => $second->id, 'photo_url' => Storage::disk('public')->url($second->path)],
        ],
        'status' => 'active',
        'municipality' => [
            'id' => $this->user->municipality->id,
            'name' => $this->user->municipality->name,
            'province' => 'Murcia',
        ],
        'user' => [
            'id' => $this->user->id,
            'name' => $this->user->name,
            'photo_url' => null,
            'reputation' => ['average' => null, 'completed_exchanges' => 0],
        ],
        'created_at' => $listing->created_at->toJSON(),
    ]]);

    Storage::disk('public')->assertExists([$first->path, $second->path]);
});

test('sin sesión no se puede publicar', function () {
    $this->postJson('/api/listings', $this->payload)->assertUnauthorized();
});

test('exige todos los campos', function () {
    $this->actingAs($this->user)
        ->postJson('/api/listings', [])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['type', 'format', 'species', 'plant_type_id', 'description', 'photos'])
        // Los campos van en inglés, pero la gente lee su nombre en español
        ->assertJsonPath('errors.type', ['El campo tipo es obligatorio.'])
        ->assertJsonPath('errors.format', ['El campo formato es obligatorio.'])
        ->assertJsonPath('errors.species', ['El campo especie es obligatorio.']);
});

test('rechaza los valores no válidos y no guarda nada', function (array $change, string $field) {
    $this->actingAs($this->user)
        ->postJson('/api/listings', [...$this->payload, ...$change])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors($field);

    expect(Listing::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'tipo' => [['type' => 'unknown'], 'type'],
    'formato' => [['format' => 'unknown'], 'format'],
    'especie larga' => [['species' => str_repeat('a', 121)], 'species'],
    'especie que no es texto' => [['species' => ['Monstera']], 'species'],
    'tipo de planta' => [['plant_type_id' => 0], 'plant_type_id'],
    'descripción larga' => [['description' => str_repeat('a', 1001)], 'description'],
    'fotos vacías' => [['photos' => []], 'photos'],
]);

test('rechaza las fotos no válidas y dice cuál es', function (Closure $photos, string $field, string $message) {
    $this->actingAs($this->user)
        ->postJson('/api/listings', [...$this->payload, 'photos' => $photos()])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors([$field => $message]);

    expect(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'más de 5 MB' => [fn () => [photo(), photo(5121)], 'photos.1', 'La foto no puede pesar más de 5 MB.'],
    'otro tipo de fichero' => [fn () => [UploadedFile::fake()->create('foto.jpg', 100, 'application/pdf')], 'photos.0', 'La foto tiene que ser JPG, PNG o WebP.'],
    'más de 5 fotos' => [fn () => array_map(fn () => photo(), range(1, 6)), 'photos', 'Puedes subir 5 fotos como máximo.'],
]);

test('si una foto está dañada no guarda ninguna y dice cuál es', function () {
    $damaged = UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg');

    $this->actingAs($this->user)
        ->postJson('/api/listings', [...$this->payload, 'photos' => [photo(), $damaged]])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['photos.1' => 'No se ha podido leer la foto. Prueba con otra.']);

    expect(Listing::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

test('bloquea las especies invasoras y explica el motivo', function (string $species) {
    $this->seed(InvasiveSpeciesSeeder::class);

    $reason = 'Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar.';

    $this->actingAs($this->user)
        ->postJson('/api/listings', [...$this->payload, 'species' => $species])
        ->assertUnprocessable()
        ->assertExactJson(['message' => $reason, 'errors' => ['species' => [$reason]]]);
})->with([
    'nombre científico' => 'Ailanthus altissima',
    'sin distinguir mayúsculas' => 'AILANTHUS ALTISSIMA',
    'dentro de un texto' => 'Agave americana variegata',
    'género entero' => 'Azolla filiculoides',
    'nombre antiguo' => 'Eichhornia crassipes',
    'nombre común' => 'Jacinto de agua',
    'nombre común con tildes cambiadas' => 'uña de leon',
    'nombre común entre paréntesis' => 'Suculenta (Uña de gato)',
]);

test('deja publicar especies que solo se parecen a las invasoras', function (string $species) {
    $this->seed(InvasiveSpeciesSeeder::class);

    $this->actingAs($this->user)
        ->postJson('/api/listings', [...$this->payload, 'species' => $species])
        ->assertCreated();
})->with([
    'nombre común ambiguo' => 'Mimosa pudica',
    'otra especie del género' => 'Tradescantia zebrina',
    'excepción del catálogo' => 'Ludwigia palustris',
    'invasora solo en Canarias' => 'Arbutus unedo',
]);

test('cualquiera puede ver un listing', function (ListingStatus $status) {
    $listing = Listing::factory()->has(ListingPhoto::factory(), 'photos')->create(['status' => $status]);

    $this->getJson("/api/listings/{$listing->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $listing->id)
        ->assertJsonPath('data.status', $status->value)
        ->assertJsonMissingPath('data.user.email');
})->with([ListingStatus::Active, ListingStatus::Reserved, ListingStatus::Completed]);

test('un listing retirado solo lo ve su dueño', function () {
    $listing = Listing::factory()->create(['status' => ListingStatus::Withdrawn]);

    $this->getJson("/api/listings/{$listing->id}")
        ->assertNotFound()
        ->assertJsonPath('message', 'No existe o ya no está disponible.');
    $this->actingAs($this->user)->getJson("/api/listings/{$listing->id}")->assertNotFound();
    $this->actingAs($listing->user)->getJson("/api/listings/{$listing->id}")->assertOk();
});

test('el listing de una cuenta suspendida no se puede ver', function () {
    $listing = Listing::factory()->for(User::factory()->suspended(), 'user')->create();

    $this->getJson("/api/listings/{$listing->id}")->assertNotFound();
});

test('un id que no es un número da 404', function () {
    $listing = Listing::factory()->create();

    $this->getJson("/api/listings/{$listing->id}abc")->assertNotFound();
});

test('retira un listing y rechaza solo sus propuestas pendientes', function () {
    $listing = Listing::factory()->for($this->user, 'user')->create();
    $pending = Proposal::factory()->for($listing)->create();
    $cancelled = Proposal::factory()->for($listing)->create(['status' => ProposalStatus::Cancelled]);
    $fromAnother = Proposal::factory()->create();

    $this->actingAs($this->user)
        ->postJson("/api/listings/{$listing->id}/withdraw")
        ->assertOk()
        ->assertJsonPath('data.id', $listing->id)
        ->assertJsonPath('data.status', 'withdrawn');

    expect($listing->refresh()->status)->toBe(ListingStatus::Withdrawn)
        ->and($pending->refresh()->status)->toBe(ProposalStatus::Rejected)
        ->and($cancelled->refresh()->status)->toBe(ProposalStatus::Cancelled)
        ->and($fromAnother->refresh()->status)->toBe(ProposalStatus::Pending);
});

test('no se puede retirar el listing de otra persona', function () {
    $listing = Listing::factory()->create();

    $this->actingAs($this->user)
        ->postJson("/api/listings/{$listing->id}/withdraw")
        ->assertForbidden()
        ->assertJsonPath('message', 'Este listing no es tuyo.');

    expect($listing->refresh()->status)->toBe(ListingStatus::Active);
});

test('solo se puede retirar un listing activo', function (ListingStatus $status) {
    $listing = Listing::factory()->for($this->user, 'user')->create(['status' => $status]);

    $this->actingAs($this->user)
        ->postJson("/api/listings/{$listing->id}/withdraw")
        ->assertConflict()
        ->assertExactJson(['message' => 'Este listing ya no está activo.', 'code' => 'listing_not_active']);

    expect($listing->refresh()->status)->toBe($status);
})->with([ListingStatus::Reserved, ListingStatus::Completed, ListingStatus::Withdrawn]);

test('lista mis listings en cualquier estado, del más reciente al más antiguo', function () {
    $older = Listing::factory()->for($this->user, 'user')->create(['status' => ListingStatus::Withdrawn, 'created_at' => now()->subDay()]);
    $newer = Listing::factory()->for($this->user, 'user')->create();
    Listing::factory()->create();

    $this->actingAs($this->user)
        ->getJson('/api/user/listings')
        ->assertOk()
        ->assertJsonPath('data.*.id', [$newer->id, $older->id])
        ->assertJsonPath('meta.total', 2);
});

test('filtra mis listings por estado y tipo', function () {
    $create = fn (ListingStatus $status, ListingType $type) => Listing::factory()->for($this->user, 'user')->create(['status' => $status, 'type' => $type]);

    $expected = $create(ListingStatus::Active, ListingType::Offer);
    $create(ListingStatus::Active, ListingType::Wanted);
    $create(ListingStatus::Withdrawn, ListingType::Offer);

    $this->actingAs($this->user)
        ->getJson('/api/user/listings?status=active&type=offer')
        ->assertOk()
        ->assertJsonPath('data.*.id', [$expected->id]);

    $this->getJson('/api/user/listings?status=unknown')
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors('status');
});

test('pagina mis listings de 12 en 12 y conserva los filtros', function () {
    Listing::factory()->for($this->user, 'user')->count(13)->create();

    $response = $this->actingAs($this->user)
        ->getJson('/api/user/listings?type=offer')
        ->assertOk()
        ->assertJsonCount(12, 'data')
        ->assertJsonPath('meta.last_page', 2);

    expect($response->json('links.next'))->toContain('type=offer', 'page=2');
});

test('mis listings necesitan sesión', function () {
    $this->getJson('/api/user/listings')->assertUnauthorized();
});

test('devuelve los tipos de planta y los seeders se pueden repetir', function () {
    PlantType::query()->delete();
    $this->seed([PlantTypeSeeder::class, InvasiveSpeciesSeeder::class]);
    $this->seed([PlantTypeSeeder::class, InvasiveSpeciesSeeder::class]);

    $this->getJson('/api/plant-types')
        ->assertOk()
        ->assertJsonCount(8, 'data')
        ->assertJsonPath('data.0.name', 'Acuáticas');
});
