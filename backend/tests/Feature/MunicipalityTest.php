<?php

use App\Models\Municipality;
use Database\Seeders\MunicipalitySeeder;

test('busca sin distinguir tildes ni mayúsculas', function (string $search) {
    $aguilas = Municipality::factory()->create(['name' => 'Águilas']);
    Municipality::factory()->create(['name' => 'Lorca']);

    $this->getJson('/api/municipalities?'.http_build_query(['search' => $search]))
        ->assertOk()
        ->assertExactJson(['data' => [
            ['id' => $aguilas->id, 'name' => 'Águilas', 'province' => 'Murcia'],
        ]]);
})->with(['aguilas', 'ÁGUILAS', 'gui']);

test('pone primero los que empiezan por el texto buscado', function () {
    foreach (['Alhama de Murcia', 'Murcia', 'Lorca'] as $name) {
        Municipality::factory()->create(['name' => $name]);
    }

    $this->getJson('/api/municipalities?search=mur')
        ->assertOk()
        ->assertJsonPath('data.*.name', ['Murcia', 'Alhama de Murcia']);
});

test('devuelve 20 como máximo', function () {
    Municipality::factory()->count(21)->create();

    $this->getJson('/api/municipalities?search=municipio')->assertOk()->assertJsonCount(20, 'data');
});

test('exige al menos dos letras o números', function (string $query) {
    $this->getJson('/api/municipalities'.$query)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('search');
})->with(['', '?search=m', '?search=%25%25', '?search[]=murcia']);

test('el seeder carga todos los municipios y se puede repetir', function () {
    $this->seed(MunicipalitySeeder::class);
    $this->seed(MunicipalitySeeder::class);

    expect(Municipality::count())->toBe(8132);

    $this->getJson('/api/municipalities?search=la union')
        ->assertOk()
        ->assertJsonPath('data.0.name', 'La Unión')
        ->assertJsonPath('data.0.province', 'Murcia');
});
