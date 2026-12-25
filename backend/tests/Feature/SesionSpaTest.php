<?php

use App\Models\User;

test('sin sesión responde 401 en JSON aunque falte la cabecera Accept', function () {
    $this->get('/api/usuario')
        ->assertUnauthorized()
        ->assertJsonStructure(['message']);
});

test('una ruta que no existe responde 404 en JSON', function () {
    $this->get('/api/no-existe')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

test('con sesión devuelve el usuario sin datos sensibles', function () {
    $usuario = User::factory()->create();

    $this->actingAs($usuario)
        ->withHeader('Origin', 'http://localhost:5173')
        ->getJson('/api/usuario')
        ->assertOk()
        ->assertExactJson(['data' => ['id' => $usuario->id, 'email' => $usuario->email]]);
});

test('la SPA obtiene la cookie CSRF', function () {
    $this->withHeader('Origin', 'http://localhost:5173')
        ->get('/sanctum/csrf-cookie')
        ->assertNoContent()
        ->assertCookie('XSRF-TOKEN');
});

test('CORS permite a la SPA enviar credenciales', function () {
    $this->withHeaders([
        'Origin' => 'http://localhost:5173',
        'Access-Control-Request-Method' => 'POST',
    ])->options('/api/usuario')
        ->assertNoContent()
        ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
        ->assertHeader('Access-Control-Allow-Credentials', 'true');
});

test('CORS no autoriza a otros orígenes', function () {
    $respuesta = $this->withHeader('Origin', 'http://otra-web.test')->get('/api/health');

    expect($respuesta->headers->get('Access-Control-Allow-Origin'))
        ->not->toBe('http://otra-web.test')
        ->not->toBe('*');
});
