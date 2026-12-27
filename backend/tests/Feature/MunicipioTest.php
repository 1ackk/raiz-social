<?php

use App\Models\Municipality;
use Database\Seeders\MunicipalitySeeder;

test('busca sin distinguir tildes ni mayúsculas', function (string $buscar) {
    $aguilas = Municipality::factory()->create(['name' => 'Águilas']);
    Municipality::factory()->create(['name' => 'Lorca']);

    $this->getJson('/api/municipios?'.http_build_query(['buscar' => $buscar]))
        ->assertOk()
        ->assertExactJson(['data' => [
            ['id' => $aguilas->id, 'nombre' => 'Águilas', 'provincia' => 'Murcia'],
        ]]);
})->with(['aguilas', 'ÁGUILAS', 'gui']);

test('pone primero los que empiezan por el texto buscado', function () {
    foreach (['Alhama de Murcia', 'Murcia', 'Lorca'] as $nombre) {
        Municipality::factory()->create(['name' => $nombre]);
    }

    $this->getJson('/api/municipios?buscar=mur')
        ->assertOk()
        ->assertJsonPath('data.*.nombre', ['Murcia', 'Alhama de Murcia']);
});

test('devuelve 20 como máximo', function () {
    Municipality::factory()->count(21)->create();

    $this->getJson('/api/municipios?buscar=municipio')->assertOk()->assertJsonCount(20, 'data');
});

test('exige al menos dos letras o números', function (string $consulta) {
    $this->getJson('/api/municipios'.$consulta)
        ->assertUnprocessable()
        ->assertJsonValidationErrors('buscar');
})->with(['', '?buscar=m', '?buscar=%25%25', '?buscar[]=murcia']);

test('el seeder provisional carga la Región de Murcia y se puede repetir', function () {
    $this->seed(MunicipalitySeeder::class);
    $this->seed(MunicipalitySeeder::class);

    expect(Municipality::count())->toBe(45);
});
