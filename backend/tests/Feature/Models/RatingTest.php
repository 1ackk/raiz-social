<?php

use App\Models\Proposal;
use App\Models\Rating;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RatingSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

test('una valoración conoce el intercambio, a su autor y al valorado', function () {
    $proposal = Proposal::factory()->completed()->create();
    $rating = Rating::factory()->create(['proposal_id' => $proposal->id])->refresh();

    expect($rating->proposal->is($proposal))->toBeTrue()
        ->and($rating->author->is($proposal->proposer))->toBeTrue()
        ->and($rating->ratedUser->is($proposal->listing->user))->toBeTrue()
        ->and($rating->stars)->toBeInt()->toBeBetween(1, 5);
});

test('las dos partes se pueden valorar', function () {
    $proposal = Proposal::factory()->completed()->create();
    $fromProposer = Rating::factory()->create(['proposal_id' => $proposal->id]);
    $fromOwner = Rating::factory()->fromOwner()->create(['proposal_id' => $proposal->id]);

    expect($proposal->ratings)->toHaveCount(2)
        ->and($proposal->proposer->writtenRatings->modelKeys())->toBe([$fromProposer->id])
        ->and($proposal->proposer->receivedRatings->modelKeys())->toBe([$fromOwner->id])
        ->and($proposal->listing->user->writtenRatings->modelKeys())->toBe([$fromOwner->id])
        ->and($proposal->listing->user->receivedRatings->modelKeys())->toBe([$fromProposer->id]);
});

test('nadie puede valorar dos veces el mismo intercambio', function () {
    $proposal = Proposal::factory()->completed()->create();
    Rating::factory()->create(['proposal_id' => $proposal->id]);

    // En una transacción: si no, el error dejaría inservible la del propio test
    expect(fn () => DB::transaction(fn () => Rating::factory()->create(['proposal_id' => $proposal->id])))
        ->toThrow(UniqueConstraintViolationException::class);

    $this->assertDatabaseCount('ratings', 1);
});

test('el formulario no puede elegir quién valora ni a quién', function () {
    $rating = new Rating(['stars' => 5, 'comment' => 'Genial', 'author_id' => 1, 'rated_user_id' => 2, 'proposal_id' => 3]);

    expect($rating->getAttributes())->toBe(['stars' => 5, 'comment' => 'Genial']);
});

test('no se puede borrar un intercambio valorado', function () {
    $rating = Rating::factory()->create();

    expect(fn () => DB::transaction(fn () => $rating->proposal->delete()))->toThrow(QueryException::class);

    $this->assertModelExists($rating);
});

test('el seeder crea las valoraciones sin inventar datos de referencia', function () {
    $this->seed(DatabaseSeeder::class);
    $municipalities = DB::table('municipalities')->count();
    $plantTypes = DB::table('plant_types')->count();

    $this->seed(RatingSeeder::class);

    $this->assertDatabaseCount('ratings', 6);
    $this->assertDatabaseCount('municipalities', $municipalities);
    $this->assertDatabaseCount('plant_types', $plantTypes);
});
