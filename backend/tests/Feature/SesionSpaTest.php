<?php

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Route;

test('sin sesión responde 401 en JSON aunque falte la cabecera Accept', function () {
    $this->get('/api/usuario')
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Tienes que iniciar sesión.']);
});

test('una ruta que no existe responde 404 en JSON', function () {
    $this->get('/api/no-existe')
        ->assertNotFound()
        ->assertJsonPath('message', 'No existe o ya no está disponible.');
});

test('un 403 responde en español y respeta el mensaje propio', function () {
    Route::get('/api/prueba-403', fn () => throw new AuthorizationException);
    Route::get('/api/prueba-403-propio', fn () => abort(403, 'Este listing no es tuyo.'));

    $this->getJson('/api/prueba-403')->assertForbidden()->assertJsonPath('message', 'No tienes permiso para hacer esto.');
    $this->getJson('/api/prueba-403-propio')->assertForbidden()->assertJsonPath('message', 'Este listing no es tuyo.');
});

test('con sesión devuelve el usuario sin datos sensibles', function () {
    $usuario = User::factory()->create();

    $this->actingAs($usuario)
        ->withHeader('Origin', 'http://localhost:5173')
        ->getJson('/api/usuario')
        ->assertOk()
        ->assertExactJson(['data' => [
            'id' => $usuario->id,
            'nombre' => $usuario->nombre,
            'email' => $usuario->email,
            'fecha_nacimiento' => $usuario->fecha_nacimiento->toDateString(),
            'rol' => 'usuario',
            'foto_url' => null,
            'descripcion' => null,
            'municipio' => [
                'id' => $usuario->municipio->id,
                'nombre' => $usuario->municipio->nombre,
                'provincia' => $usuario->municipio->provincia,
            ],
            'reputacion' => ['media' => null, 'intercambios_completados' => 0],
            'notificaciones_no_leidas' => 0,
            'created_at' => $usuario->created_at->toJSON(),
        ]]);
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
