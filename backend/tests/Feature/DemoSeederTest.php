<?php

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Models\InvasiveSpecies;
use App\Models\Listing;
use App\Models\Plant;
use App\Models\PlantType;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->seed(DemoSeeder::class);
});

test('el seeder de demostración se puede repetir sin duplicar nada', function () {
    $this->seed(DemoSeeder::class);

    expect(User::count())->toBe(6)
        ->and(User::where('role', 'moderator')->count())->toBe(1)
        ->and(Plant::count())->toBe(10)
        ->and(Listing::count())->toBe(16);
});

test('hay listings de demostración para todos los filtros', function () {
    foreach (PlantType::all() as $plantType) {
        expect(Listing::where('plant_type_id', $plantType->id)->count())->toBe(2, $plantType->name);
    }

    expect(Listing::where('type', ListingType::Offer)->count())->toBe(11)
        ->and(Listing::where('type', ListingType::Wanted)->count())->toBe(5)
        ->and(Listing::where('status', ListingStatus::Withdrawn)->count())->toBe(1);
});

test('cada planta y cada listing de demostración tienen su foto', function () {
    foreach (Listing::with('photos')->get() as $listing) {
        expect($listing->photos)->toHaveCount(1);
        Storage::disk('public')->assertExists($listing->photos->first()->path);
    }

    Storage::disk('public')->assertExists(Plant::pluck('photo')->all());
});

test('ninguna especie de demostración es invasora', function () {
    $species = Listing::pluck('species')->merge(Plant::pluck('species'))->unique();

    expect($species->filter(fn (string $name) => InvasiveSpecies::includes($name)))->toBeEmpty();
});

test('se puede entrar con una cuenta de demostración', function () {
    $this->postJson('/api/login', ['email' => 'pablo@example.com', 'password' => 'password'])->assertOk();
});
