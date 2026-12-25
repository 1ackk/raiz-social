<?php

use Illuminate\Support\Facades\DB;

test('la API responde y conecta con la base de datos', function () {
    $this->getJson('/api/health')
        ->assertOk()
        ->assertExactJson(['status' => 'ok', 'database' => 'ok']);
});

test('avisa con un 503 si la base de datos no responde', function () {
    DB::shouldReceive('select')->once()->andThrow(new RuntimeException('Sin conexión'));

    $this->getJson('/api/health')
        ->assertServiceUnavailable()
        ->assertExactJson(['status' => 'error', 'database' => 'error']);
});

test('no abre sesión aunque la petición venga de la SPA', function () {
    $this->withHeader('Origin', 'http://localhost:5173')
        ->getJson('/api/health')
        ->assertOk()
        ->assertCookieMissing(config('session.cookie'));
});
