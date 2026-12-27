<?php

use App\Models\Message;
use App\Models\Proposal;
use Carbon\CarbonInterface;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MessageSeeder;
use Illuminate\Support\Facades\DB;

test('un mensaje nuevo no está leído ni retirado y conoce su propuesta y su autor', function () {
    $proposal = Proposal::factory()->create();
    $message = Message::factory()->create(['proposal_id' => $proposal->id])->refresh();

    expect($message->proposal->is($proposal))->toBeTrue()
        ->and($message->author->is($proposal->proposer))->toBeTrue()
        ->and($message->read_at)->toBeNull()
        ->and($message->removed_at)->toBeNull();
});

test('las fechas de lectura y de retirada se leen como fechas', function () {
    $message = Message::factory()->read()->removed()->create()->refresh();

    expect($message->read_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($message->removed_at)->toBeInstanceOf(CarbonInterface::class);
});

test('la conversación reúne los mensajes de las dos partes y de ninguna otra propuesta', function () {
    $proposal = Proposal::factory()->create();
    $first = Message::factory()->create(['proposal_id' => $proposal->id]);
    $second = Message::factory()->fromOwner()->create(['proposal_id' => $proposal->id]);
    Message::factory()->create();

    expect($proposal->messages->modelKeys())->toEqualCanonicalizing([$first->id, $second->id])
        ->and($proposal->proposer->sentMessages->modelKeys())->toBe([$first->id])
        ->and($proposal->listing->user->sentMessages->modelKeys())->toBe([$second->id]);
});

test('quien escribe solo rellena el texto', function () {
    $message = new Message(['body' => 'Hola', 'author_id' => 1, 'proposal_id' => 2, 'removed_at' => now()]);

    expect($message->getAttributes())->toBe(['body' => 'Hola']);
});

test('el seeder crea una conversación con el último mensaje sin leer', function () {
    $this->seed(DatabaseSeeder::class);
    $municipalities = DB::table('municipalities')->count();

    $this->seed(MessageSeeder::class);

    $this->assertDatabaseCount('messages', 3);
    $this->assertDatabaseCount('municipalities', $municipalities);
    expect(Message::query()->whereNull('read_at')->sole()->body)->toBe('Allí estaré con el esqueje.');
});
