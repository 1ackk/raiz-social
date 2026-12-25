<?php

use App\Enums\EstadoListing;
use App\Enums\EstadoPropuesta;
use App\Enums\TipoListing;
use App\Models\FotoListing;
use App\Models\Listing;
use App\Models\Propuesta;
use App\Models\TipoPlanta;
use App\Models\User;
use Database\Seeders\EspecieInvasoraSeeder;
use Database\Seeders\TipoPlantaSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->usuario = User::factory()->create();
    $this->datos = [
        'tipo' => 'ofrezco',
        'formato' => 'esqueje',
        'especie' => 'Monstera deliciosa',
        'tipo_planta_id' => TipoPlanta::factory()->create()->id,
        'descripcion' => 'Esqueje enraizado en agua, con dos hojas.',
        'fotos' => [foto()],
    ];
});

function foto(int $kilobytes = 100): UploadedFile
{
    return UploadedFile::fake()->image('foto.jpg')->size($kilobytes);
}

test('publica un listing con sus fotos', function () {
    $respuesta = $this->actingAs($this->usuario)
        ->postJson('/api/listings', [...$this->datos, 'fotos' => [foto(), foto(5120)]])
        ->assertCreated();

    $listing = Listing::sole();
    [$primera, $segunda] = $listing->fotos;

    $respuesta->assertExactJson(['data' => [
        'id' => $listing->id,
        'tipo' => 'ofrezco',
        'formato' => 'esqueje',
        'especie' => 'Monstera deliciosa',
        'tipo_planta' => ['id' => $listing->tipoPlanta->id, 'nombre' => $listing->tipoPlanta->nombre],
        'descripcion' => 'Esqueje enraizado en agua, con dos hojas.',
        'fotos' => [
            ['id' => $primera->id, 'foto_url' => Storage::disk('public')->url($primera->ruta)],
            ['id' => $segunda->id, 'foto_url' => Storage::disk('public')->url($segunda->ruta)],
        ],
        'estado' => 'activo',
        'municipio' => [
            'id' => $this->usuario->municipio->id,
            'nombre' => $this->usuario->municipio->nombre,
            'provincia' => 'Murcia',
        ],
        'usuario' => [
            'id' => $this->usuario->id,
            'nombre' => $this->usuario->nombre,
            'foto_url' => null,
            'reputacion' => ['media' => null, 'intercambios_completados' => 0],
        ],
        'created_at' => $listing->created_at->toJSON(),
    ]]);

    Storage::disk('public')->assertExists([$primera->ruta, $segunda->ruta]);
});

test('sin sesión no se puede publicar', function () {
    $this->postJson('/api/listings', $this->datos)->assertUnauthorized();
});

test('exige todos los campos', function () {
    $this->actingAs($this->usuario)
        ->postJson('/api/listings', [])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['tipo', 'formato', 'especie', 'tipo_planta_id', 'descripcion', 'fotos']);
});

test('rechaza los valores no válidos y no guarda nada', function (array $cambio, string $campo) {
    $this->actingAs($this->usuario)
        ->postJson('/api/listings', [...$this->datos, ...$cambio])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors($campo);

    expect(Listing::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'tipo' => [['tipo' => 'vendo'], 'tipo'],
    'formato' => [['formato' => 'maceta'], 'formato'],
    'especie larga' => [['especie' => str_repeat('a', 121)], 'especie'],
    'especie que no es texto' => [['especie' => ['Monstera']], 'especie'],
    'tipo de planta' => [['tipo_planta_id' => 0], 'tipo_planta_id'],
    'descripción larga' => [['descripcion' => str_repeat('a', 1001)], 'descripcion'],
    'fotos vacías' => [['fotos' => []], 'fotos'],
]);

test('rechaza las fotos no válidas y dice cuál es', function (Closure $fotos, string $campo, string $mensaje) {
    $this->actingAs($this->usuario)
        ->postJson('/api/listings', [...$this->datos, 'fotos' => $fotos()])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors([$campo => $mensaje]);

    expect(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'más de 5 MB' => [fn () => [foto(), foto(5121)], 'fotos.1', 'La foto no puede pesar más de 5 MB.'],
    'otro tipo de fichero' => [fn () => [UploadedFile::fake()->create('foto.jpg', 100, 'application/pdf')], 'fotos.0', 'La foto tiene que ser JPG, PNG o WebP.'],
    'más de 5 fotos' => [fn () => array_map(fn () => foto(), range(1, 6)), 'fotos', 'Puedes subir 5 fotos como máximo.'],
]);

test('si una foto está dañada no guarda ninguna y dice cuál es', function () {
    $danada = UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg');

    $this->actingAs($this->usuario)
        ->postJson('/api/listings', [...$this->datos, 'fotos' => [foto(), $danada]])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['fotos.1' => 'No se ha podido leer la foto. Prueba con otra.']);

    expect(Listing::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

test('bloquea las especies invasoras y explica el motivo', function (string $especie) {
    $this->seed(EspecieInvasoraSeeder::class);

    $motivo = 'Esta especie está en el Catálogo español de especies exóticas invasoras (RD 630/2013) y no se puede intercambiar.';

    $this->actingAs($this->usuario)
        ->postJson('/api/listings', [...$this->datos, 'especie' => $especie])
        ->assertUnprocessable()
        ->assertExactJson(['message' => $motivo, 'errors' => ['especie' => [$motivo]]]);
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

test('deja publicar especies que solo se parecen a las invasoras', function (string $especie) {
    $this->seed(EspecieInvasoraSeeder::class);

    $this->actingAs($this->usuario)
        ->postJson('/api/listings', [...$this->datos, 'especie' => $especie])
        ->assertCreated();
})->with([
    'nombre común ambiguo' => 'Mimosa pudica',
    'otra especie del género' => 'Tradescantia zebrina',
    'excepción del catálogo' => 'Ludwigia palustris',
    'invasora solo en Canarias' => 'Arbutus unedo',
]);

test('cualquiera puede ver un listing', function (EstadoListing $estado) {
    $listing = Listing::factory()->has(FotoListing::factory(), 'fotos')->create(['estado' => $estado]);

    $this->getJson("/api/listings/{$listing->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $listing->id)
        ->assertJsonPath('data.estado', $estado->value)
        ->assertJsonMissingPath('data.usuario.email');
})->with([EstadoListing::Activo, EstadoListing::Reservado, EstadoListing::Completado]);

test('un listing retirado solo lo ve su dueño', function () {
    $listing = Listing::factory()->create(['estado' => EstadoListing::Retirado]);

    $this->getJson("/api/listings/{$listing->id}")
        ->assertNotFound()
        ->assertJsonPath('message', 'No existe o ya no está disponible.');
    $this->actingAs($this->usuario)->getJson("/api/listings/{$listing->id}")->assertNotFound();
    $this->actingAs($listing->usuario)->getJson("/api/listings/{$listing->id}")->assertOk();
});

test('el listing de una cuenta suspendida no se puede ver', function () {
    $listing = Listing::factory()->for(User::factory()->suspendido(), 'usuario')->create();

    $this->getJson("/api/listings/{$listing->id}")->assertNotFound();
});

test('un id que no es un número da 404', function () {
    $listing = Listing::factory()->create();

    $this->getJson("/api/listings/{$listing->id}abc")->assertNotFound();
});

test('retira un listing y rechaza solo sus propuestas pendientes', function () {
    $listing = Listing::factory()->for($this->usuario, 'usuario')->create();
    $pendiente = Propuesta::factory()->for($listing)->create();
    $cancelada = Propuesta::factory()->for($listing)->create(['estado' => EstadoPropuesta::Cancelada]);
    $deOtro = Propuesta::factory()->create();

    $this->actingAs($this->usuario)
        ->postJson("/api/listings/{$listing->id}/retirar")
        ->assertOk()
        ->assertJsonPath('data.id', $listing->id)
        ->assertJsonPath('data.estado', 'retirado');

    expect($listing->refresh()->estado)->toBe(EstadoListing::Retirado)
        ->and($pendiente->refresh()->estado)->toBe(EstadoPropuesta::Rechazada)
        ->and($cancelada->refresh()->estado)->toBe(EstadoPropuesta::Cancelada)
        ->and($deOtro->refresh()->estado)->toBe(EstadoPropuesta::Pendiente);
});

test('no se puede retirar el listing de otra persona', function () {
    $listing = Listing::factory()->create();

    $this->actingAs($this->usuario)
        ->postJson("/api/listings/{$listing->id}/retirar")
        ->assertForbidden()
        ->assertJsonPath('message', 'Este listing no es tuyo.');

    expect($listing->refresh()->estado)->toBe(EstadoListing::Activo);
});

test('solo se puede retirar un listing activo', function (EstadoListing $estado) {
    $listing = Listing::factory()->for($this->usuario, 'usuario')->create(['estado' => $estado]);

    $this->actingAs($this->usuario)
        ->postJson("/api/listings/{$listing->id}/retirar")
        ->assertConflict()
        ->assertExactJson(['message' => 'Este listing ya no está activo.', 'codigo' => 'listing_no_activo']);

    expect($listing->refresh()->estado)->toBe($estado);
})->with([EstadoListing::Reservado, EstadoListing::Completado, EstadoListing::Retirado]);

test('lista mis listings en cualquier estado, del más reciente al más antiguo', function () {
    $antiguo = Listing::factory()->for($this->usuario, 'usuario')->create(['estado' => EstadoListing::Retirado, 'created_at' => now()->subDay()]);
    $reciente = Listing::factory()->for($this->usuario, 'usuario')->create();
    Listing::factory()->create();

    $this->actingAs($this->usuario)
        ->getJson('/api/usuario/listings')
        ->assertOk()
        ->assertJsonPath('data.*.id', [$reciente->id, $antiguo->id])
        ->assertJsonPath('meta.total', 2);
});

test('filtra mis listings por estado y tipo', function () {
    $crear = fn (EstadoListing $estado, TipoListing $tipo) => Listing::factory()->for($this->usuario, 'usuario')->create(['estado' => $estado, 'tipo' => $tipo]);

    $buscado = $crear(EstadoListing::Activo, TipoListing::Ofrezco);
    $crear(EstadoListing::Activo, TipoListing::Busco);
    $crear(EstadoListing::Retirado, TipoListing::Ofrezco);

    $this->actingAs($this->usuario)
        ->getJson('/api/usuario/listings?estado=activo&tipo=ofrezco')
        ->assertOk()
        ->assertJsonPath('data.*.id', [$buscado->id]);

    $this->getJson('/api/usuario/listings?estado=perdido')
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors('estado');
});

test('pagina mis listings de 12 en 12 y conserva los filtros', function () {
    Listing::factory()->for($this->usuario, 'usuario')->count(13)->create();

    $respuesta = $this->actingAs($this->usuario)
        ->getJson('/api/usuario/listings?tipo=ofrezco')
        ->assertOk()
        ->assertJsonCount(12, 'data')
        ->assertJsonPath('meta.last_page', 2);

    expect($respuesta->json('links.next'))->toContain('tipo=ofrezco', 'page=2');
});

test('mis listings necesitan sesión', function () {
    $this->getJson('/api/usuario/listings')->assertUnauthorized();
});

test('devuelve los tipos de planta y los seeders se pueden repetir', function () {
    TipoPlanta::query()->delete();
    $this->seed([TipoPlantaSeeder::class, EspecieInvasoraSeeder::class]);
    $this->seed([TipoPlantaSeeder::class, EspecieInvasoraSeeder::class]);

    $this->getJson('/api/tipos-planta')
        ->assertOk()
        ->assertJsonCount(7, 'data')
        ->assertJsonPath('data.0.nombre', 'Interior');
});
