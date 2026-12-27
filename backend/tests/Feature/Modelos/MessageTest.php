<?php

use App\Models\Message;
use App\Models\Propuesta;
use Carbon\CarbonInterface;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MessageSeeder;
use Illuminate\Support\Facades\DB;

test('un mensaje nuevo no está leído ni retirado y conoce su propuesta y su autor', function () {
    $propuesta = Propuesta::factory()->create();
    $mensaje = Message::factory()->create(['proposal_id' => $propuesta->id])->refresh();

    expect($mensaje->proposal->is($propuesta))->toBeTrue()
        ->and($mensaje->author->is($propuesta->proponente))->toBeTrue()
        ->and($mensaje->read_at)->toBeNull()
        ->and($mensaje->removed_at)->toBeNull();
});

test('las fechas de lectura y de retirada se leen como fechas', function () {
    $mensaje = Message::factory()->leido()->retirado()->create()->refresh();

    expect($mensaje->read_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($mensaje->removed_at)->toBeInstanceOf(CarbonInterface::class);
});

test('la conversación reúne los mensajes de las dos partes y de ninguna otra propuesta', function () {
    $propuesta = Propuesta::factory()->create();
    $primero = Message::factory()->create(['proposal_id' => $propuesta->id]);
    $segundo = Message::factory()->delPropietario()->create(['proposal_id' => $propuesta->id]);
    Message::factory()->create();

    expect($propuesta->messages->modelKeys())->toEqualCanonicalizing([$primero->id, $segundo->id])
        ->and($propuesta->proponente->sentMessages->modelKeys())->toBe([$primero->id])
        ->and($propuesta->listing->usuario->sentMessages->modelKeys())->toBe([$segundo->id]);
});

test('quien escribe solo rellena el texto', function () {
    $mensaje = new Message(['body' => 'Hola', 'author_id' => 1, 'proposal_id' => 2, 'removed_at' => now()]);

    expect($mensaje->getAttributes())->toBe(['body' => 'Hola']);
});

test('el seeder crea una conversación con el último mensaje sin leer', function () {
    $this->seed(DatabaseSeeder::class);
    $municipios = DB::table('municipios')->count();

    $this->seed(MessageSeeder::class);

    $this->assertDatabaseCount('messages', 3);
    $this->assertDatabaseCount('municipios', $municipios);
    expect(Message::query()->whereNull('read_at')->sole()->body)->toBe('Allí estaré con el esqueje.');
});
