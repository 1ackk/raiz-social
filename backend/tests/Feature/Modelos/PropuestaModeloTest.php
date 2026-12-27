<?php

use App\Enums\EstadoPropuesta;
use App\Models\Listing;
use App\Models\Plant;
use App\Models\Proposal;
use App\Models\User;
use Carbon\CarbonInterface;

test('una propuesta nueva está pendiente y sin fechas', function () {
    $propuesta = Proposal::factory()->create()->refresh();

    expect($propuesta->status)->toBe(EstadoPropuesta::Pendiente)
        ->and($propuesta->accepted_at)->toBeNull()
        ->and($propuesta->owner_confirmed_at)->toBeNull()
        ->and($propuesta->proposer_confirmed_at)->toBeNull()
        ->and($propuesta->completed_at)->toBeNull()
        ->and($propuesta->cancelled_at)->toBeNull()
        ->and($propuesta->cancelledBy)->toBeNull();
});

test('las fechas de un intercambio completado se leen como fechas', function () {
    $propuesta = Proposal::factory()->completed()->create()->refresh();

    expect($propuesta->status)->toBe(EstadoPropuesta::Completada)
        ->and($propuesta->accepted_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($propuesta->owner_confirmed_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($propuesta->proposer_confirmed_at)->toBeInstanceOf(CarbonInterface::class)
        ->and($propuesta->completed_at)->toBeInstanceOf(CarbonInterface::class);
});

test('guarda quién canceló y cuándo', function () {
    $propuesta = Proposal::factory()->create();

    $propuesta->cancelledBy()->associate($propuesta->proposer);
    $propuesta->forceFill(['cancelled_at' => now()])->save();
    $propuesta->refresh();

    expect($propuesta->cancelledBy->is($propuesta->proposer))->toBeTrue()
        ->and($propuesta->cancelled_at)->toBeInstanceOf(CarbonInterface::class);
});

test('quien propone no puede rellenar las fechas ni las confirmaciones', function () {
    $propuesta = new Proposal(['message' => 'Hola', 'accepted_at' => now(), 'owner_confirmed_at' => now()]);

    expect($propuesta->message)->toBe('Hola')
        ->and($propuesta->accepted_at)->toBeNull()
        ->and($propuesta->owner_confirmed_at)->toBeNull();
});

test('un usuario tiene perfil, listings y plantas', function () {
    $usuario = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $usuario->id]);
    $planta = Plant::factory()->create(['user_id' => $usuario->id]);
    Plant::factory()->create();

    expect($usuario->refresh()->photo)->toBeNull()
        ->and($usuario->bio)->toBeNull()
        ->and($usuario->listings->modelKeys())->toBe([$listing->id])
        ->and($usuario->plants->modelKeys())->toBe([$planta->id])
        ->and($planta->user->is($usuario))->toBeTrue();
});
