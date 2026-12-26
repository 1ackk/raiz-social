<?php

use App\Models\Propuesta;
use App\Models\Rating;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RatingSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

test('una valoración conoce el intercambio, a su autor y al valorado', function () {
    $propuesta = Propuesta::factory()->completada()->create();
    $valoracion = Rating::factory()->create(['proposal_id' => $propuesta->id])->refresh();

    expect($valoracion->proposal->is($propuesta))->toBeTrue()
        ->and($valoracion->author->is($propuesta->proponente))->toBeTrue()
        ->and($valoracion->ratedUser->is($propuesta->listing->usuario))->toBeTrue()
        ->and($valoracion->stars)->toBeInt()->toBeBetween(1, 5);
});

test('las dos partes se pueden valorar', function () {
    $propuesta = Propuesta::factory()->completada()->create();
    $delProponente = Rating::factory()->create(['proposal_id' => $propuesta->id]);
    $delPropietario = Rating::factory()->delPropietario()->create(['proposal_id' => $propuesta->id]);

    expect($propuesta->ratings)->toHaveCount(2)
        ->and($propuesta->proponente->writtenRatings->modelKeys())->toBe([$delProponente->id])
        ->and($propuesta->proponente->receivedRatings->modelKeys())->toBe([$delPropietario->id])
        ->and($propuesta->listing->usuario->writtenRatings->modelKeys())->toBe([$delPropietario->id])
        ->and($propuesta->listing->usuario->receivedRatings->modelKeys())->toBe([$delProponente->id]);
});

test('nadie puede valorar dos veces el mismo intercambio', function () {
    $propuesta = Propuesta::factory()->completada()->create();
    Rating::factory()->create(['proposal_id' => $propuesta->id]);

    // En una transacción: si no, el error dejaría inservible la del propio test
    expect(fn () => DB::transaction(fn () => Rating::factory()->create(['proposal_id' => $propuesta->id])))
        ->toThrow(UniqueConstraintViolationException::class);

    $this->assertDatabaseCount('ratings', 1);
});

test('el formulario no puede elegir quién valora ni a quién', function () {
    $valoracion = new Rating(['stars' => 5, 'comment' => 'Genial', 'author_id' => 1, 'rated_user_id' => 2, 'proposal_id' => 3]);

    expect($valoracion->getAttributes())->toBe(['stars' => 5, 'comment' => 'Genial']);
});

test('no se puede borrar un intercambio valorado', function () {
    $valoracion = Rating::factory()->create();

    expect(fn () => DB::transaction(fn () => $valoracion->proposal->delete()))->toThrow(QueryException::class);

    $this->assertModelExists($valoracion);
});

test('el seeder crea las valoraciones sin inventar datos de referencia', function () {
    $this->seed(DatabaseSeeder::class);
    $municipios = DB::table('municipios')->count();
    $tipos = DB::table('tipos_planta')->count();

    $this->seed(RatingSeeder::class);

    $this->assertDatabaseCount('ratings', 6);
    $this->assertDatabaseCount('municipios', $municipios);
    $this->assertDatabaseCount('tipos_planta', $tipos);
});
