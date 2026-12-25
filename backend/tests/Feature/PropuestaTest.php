<?php

use App\Enums\EstadoListing;
use App\Enums\EstadoPropuesta;
use App\Enums\TipoListing;
use App\Models\FotoListing;
use App\Models\Listing;
use App\Models\Planta;
use App\Models\Propuesta;
use App\Models\User;
use Database\Seeders\EspecieInvasoraSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->usuario = User::factory()->create();
    $this->listing = Listing::factory()->has(FotoListing::factory(), 'fotos')->create();
    $this->planta = Planta::factory()->create(['user_id' => $this->usuario->id]);
    $this->ruta = "/api/listings/{$this->listing->id}/propuestas";
});

test('propone un intercambio con una planta de su jardín', function () {
    $respuesta = $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id, 'mensaje' => '¿Te interesa?'])
        ->assertCreated();

    $propuesta = Propuesta::sole();
    $persona = fn (User $usuario) => [
        'id' => $usuario->id,
        'nombre' => $usuario->nombre,
        'foto_url' => null,
        'reputacion' => ['media' => null, 'intercambios_completados' => 0],
    ];

    $respuesta->assertExactJson(['data' => [
        'id' => $propuesta->id,
        'estado' => 'pendiente',
        'mensaje' => '¿Te interesa?',
        'listing' => [
            'id' => $this->listing->id,
            'tipo' => 'ofrezco',
            'formato' => 'esqueje',
            'especie' => 'Monstera deliciosa',
            'foto_url' => Storage::disk('public')->url('listings/prueba.webp'),
            'estado' => 'activo',
        ],
        'ofrece' => [
            'origen' => 'planta',
            'id' => $this->planta->id,
            'especie' => 'Epipremnum aureum',
            'foto_url' => Storage::disk('public')->url('plantas/prueba.webp'),
        ],
        'propietario' => $persona($this->listing->usuario),
        'proponente' => $persona($this->usuario),
        'confirmaciones' => ['propietario' => false, 'proponente' => false],
        'puede_valorar' => false,
        'mi_valoracion' => null,
        'mensajes_no_leidos' => 0,
        'created_at' => $propuesta->created_at->toJSON(),
        'aceptada_at' => null,
        'completada_at' => null,
        'cancelada_at' => null,
        'cancelada_por_id' => null,
    ]]);
});

test('propone un intercambio con un listing suyo y sin mensaje', function () {
    $ofrecido = Listing::factory()->for($this->usuario, 'usuario')->has(FotoListing::factory(), 'fotos')->create(['especie' => 'Hedera helix']);

    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['listing_ofrecido_id' => $ofrecido->id])
        ->assertCreated()
        ->assertJsonPath('data.mensaje', null)
        ->assertJsonPath('data.ofrece', [
            'origen' => 'listing',
            'id' => $ofrecido->id,
            'especie' => 'Hedera helix',
            'foto_url' => Storage::disk('public')->url('listings/prueba.webp'),
        ]);
});

test('hay que ofrecer una planta o un listing, y solo una cosa', function () {
    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['mensaje' => 'Hola'])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['planta_ofrecida_id', 'listing_ofrecido_id']);

    $ofrecido = Listing::factory()->for($this->usuario, 'usuario')->create();

    $this->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id, 'listing_ofrecido_id' => $ofrecido->id])
        ->assertUnprocessable()
        ->assertJsonPath('message', fn (string $mensaje) => str_starts_with($mensaje, 'Ofrece una planta o un listing, no las dos cosas.'));

    // El campo que no se usa puede llegar vacío
    $this->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id, 'listing_ofrecido_id' => null])->assertCreated();
});

test('no se puede ofrecer una planta de otra persona ni una borrada', function () {
    $ajena = Planta::factory()->create();
    $this->planta->delete();

    foreach ([$ajena, $this->planta] as $planta) {
        $this->actingAs($this->usuario)
            ->postJson($this->ruta, ['planta_ofrecida_id' => $planta->id])
            ->assertUnprocessable()
            ->assertOnlyJsonValidationErrors(['planta_ofrecida_id' => 'Elige una planta de tu jardín.']);
    }
});

test('solo se puede ofrecer un listing propio, activo y de ofrezco', function (Closure $datos) {
    $ofrecido = Listing::factory()->create(['user_id' => $this->usuario->id, ...$datos()]);

    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['listing_ofrecido_id' => $ofrecido->id])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors('listing_ofrecido_id');
})->with([
    'de otra persona' => [fn () => ['user_id' => User::factory()]],
    'reservado' => [fn () => ['estado' => EstadoListing::Reservado]],
    'de busco' => [fn () => ['tipo' => TipoListing::Busco]],
]);

test('no se puede ofrecer una planta invasora', function () {
    $this->seed(EspecieInvasoraSeeder::class);
    $this->planta->update(['especie' => 'Ailanthus altissima']);

    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['planta_ofrecida_id' => 'especies exóticas invasoras']);

    expect(Propuesta::count())->toBe(0);
});

test('el mensaje tiene 500 caracteres como máximo', function () {
    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id, 'mensaje' => str_repeat('a', 501)])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors('mensaje');
});

test('no se puede proponer en un listing propio', function () {
    $this->actingAs($this->listing->usuario)
        ->postJson($this->ruta, [])
        ->assertForbidden()
        ->assertJsonPath('message', 'No puedes proponerte un intercambio a ti mismo.');
});

test('no se puede proponer en el listing de una cuenta suspendida', function () {
    $this->listing->usuario->forceFill(['suspendido_at' => now()])->save();

    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id])
        ->assertNotFound();
});

test('avisa si el listing ya no está disponible', function (EstadoListing $estado) {
    $this->listing->forceFill(['estado' => $estado])->save();

    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id])
        ->assertConflict()
        ->assertExactJson(['message' => 'Este listing ya no está disponible.', 'codigo' => 'listing_no_disponible']);
})->with([EstadoListing::Reservado, EstadoListing::Completado, EstadoListing::Retirado]);

test('no deja tener dos propuestas pendientes para el mismo listing y enlaza la existente', function () {
    $existente = Propuesta::factory()->for($this->listing)->create(['proponente_id' => $this->usuario->id]);

    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id])
        ->assertConflict()
        ->assertExactJson([
            'message' => 'Ya tienes una propuesta pendiente para este listing.',
            'codigo' => 'propuesta_duplicada',
            'propuesta_id' => $existente->id,
        ]);

    expect(Propuesta::count())->toBe(1);
});

test('se puede proponer si la pendiente es de otra persona o la mía se rechazó', function () {
    Propuesta::factory()->for($this->listing)->create();
    Propuesta::factory()->for($this->listing)->create([
        'proponente_id' => $this->usuario->id,
        'estado' => EstadoPropuesta::Rechazada,
    ]);

    $this->actingAs($this->usuario)
        ->postJson($this->ruta, ['planta_ofrecida_id' => $this->planta->id])
        ->assertCreated();
});

test('las rutas de propuestas necesitan sesión', function () {
    $propuesta = Propuesta::factory()->create();

    $this->postJson($this->ruta, [])->assertUnauthorized();
    $this->getJson('/api/propuestas')->assertUnauthorized();
    $this->getJson("/api/propuestas/{$propuesta->id}")->assertUnauthorized();
});

test('lista mis propuestas por bandeja, de la más reciente a la más antigua', function () {
    $enviada = Propuesta::factory()->create(['proponente_id' => $this->usuario->id, 'created_at' => now()->subDay()]);
    $recibida = Propuesta::factory()->for(Listing::factory()->for($this->usuario, 'usuario'))->create();
    Propuesta::factory()->create();

    $this->actingAs($this->usuario);

    $this->getJson('/api/propuestas')->assertOk()->assertJsonPath('data.*.id', [$recibida->id, $enviada->id]);
    $this->getJson('/api/propuestas?bandeja=enviadas')->assertOk()->assertJsonPath('data.*.id', [$enviada->id]);
    $this->getJson('/api/propuestas?bandeja=recibidas')->assertOk()->assertJsonPath('data.*.id', [$recibida->id]);
});

test('filtra mis propuestas por estado sin mezclar las de otros', function () {
    $mia = Propuesta::factory()->create(['proponente_id' => $this->usuario->id, 'estado' => EstadoPropuesta::Rechazada]);
    Propuesta::factory()->create(['proponente_id' => $this->usuario->id]);
    Propuesta::factory()->create(['estado' => EstadoPropuesta::Rechazada]);

    $this->actingAs($this->usuario)
        ->getJson('/api/propuestas?estado=rechazada')
        ->assertOk()
        ->assertJsonPath('data.*.id', [$mia->id]);

    $this->getJson('/api/propuestas?bandeja=otra&estado=otro')
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['bandeja', 'estado']);
});

test('solo las dos partes pueden ver una propuesta', function () {
    $propuesta = Propuesta::factory()->for($this->listing)->create();

    foreach ([$propuesta->proponente, $this->listing->usuario] as $parte) {
        $this->actingAs($parte)->getJson("/api/propuestas/{$propuesta->id}")->assertOk()->assertJsonPath('data.id', $propuesta->id);
    }

    $this->actingAs($this->usuario)
        ->getJson("/api/propuestas/{$propuesta->id}")
        ->assertForbidden()
        ->assertJsonPath('message', 'Esta propuesta no es tuya.');
});

test('la propuesta sigue mostrando una planta borrada después', function () {
    $propuesta = Propuesta::factory()->create(['proponente_id' => $this->usuario->id, 'planta_ofrecida_id' => $this->planta->id]);
    $this->planta->delete();

    $this->actingAs($this->usuario)
        ->getJson("/api/propuestas/{$propuesta->id}")
        ->assertOk()
        ->assertJsonPath('data.ofrece.id', $this->planta->id);
});
