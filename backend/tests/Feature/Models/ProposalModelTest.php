<?php

use App\Enums\ProposalStatus;
use App\Models\Listing;
use App\Models\Plant;
use App\Models\Proposal;
use App\Models\User;
use Carbon\CarbonInterface;

test('una propuesta nueva está pendiente y sin fechas', function () {
    $proposal = Proposal::factory()->create()->refresh();

    expect($proposal->status)->toBe(ProposalStatus::Pending)
        ->and($proposal->accepted_at)->toBeNull()
        ->and($proposal->owner_confirmed_at)->toBeNull()
        ->and($proposal->proposer_confirmed_at)->toBeNull()
        ->and($proposal->completed_at)->toBeNull()
        ->and($proposal->cancelled_at)->toBeNull()
        ->and($proposal->cancelledBy)->toBeNull();
});

test('las fechas de un intercambio completado se leen como fechas', function () {
    $proposal = Proposal::factory()->completed()->create()->refresh();

    expect($proposal->status)->toBe(ProposalStatus::Completed)
        ->and($proposal->accepted_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($proposal->owner_confirmed_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($proposal->proposer_confirmed_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($proposal->completed_at)->toBeInstanceOf(CarbonInterface::class);
});

test('guarda quién canceló y cuándo', function () {
    $proposal = Proposal::factory()->create();

    $proposal->cancelledBy()->associate($proposal->proposer);
    $proposal->forceFill(['cancelled_at' => now()])->save();
    $proposal->refresh();

    expect($proposal->cancelledBy->is($proposal->proposer))->toBeTrue()
        ->and($proposal->cancelled_at)->toBeInstanceOf(CarbonInterface::class);
});

test('quien propone no puede rellenar las fechas ni las confirmaciones', function () {
    $proposal = new Proposal(['message' => 'Hola', 'accepted_at' => now(), 'owner_confirmed_at' => now()]);

    expect($proposal->message)->toBe('Hola')
        ->and($proposal->accepted_at)->toBeNull()
        ->and($proposal->owner_confirmed_at)->toBeNull();
});

test('un usuario tiene perfil, listings y plantas', function () {
    $user = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $user->id]);
    $plant = Plant::factory()->create(['user_id' => $user->id]);
    Plant::factory()->create();

    expect($user->refresh()->photo)->toBeNull()
        ->and($user->bio)->toBeNull()
        ->and($user->listings->modelKeys())->toBe([$listing->id])
        ->and($user->plants->modelKeys())->toBe([$plant->id])
        ->and($plant->user->is($user))->toBeTrue();
});
