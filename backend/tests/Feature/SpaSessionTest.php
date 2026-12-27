<?php

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Route;

test('sin sesión responde 401 en JSON aunque falte la cabecera Accept', function () {
    $this->get('/api/user')
        ->assertUnauthorized()
        ->assertExactJson(['message' => 'Tienes que iniciar sesión.']);
});

test('una ruta que no existe responde 404 en JSON', function () {
    $this->get('/api/missing')
        ->assertNotFound()
        ->assertJsonPath('message', 'No existe o ya no está disponible.');
});

test('un 403 responde en español y respeta el mensaje propio', function () {
    Route::get('/api/test-403', fn () => throw new AuthorizationException);
    Route::get('/api/test-403-custom', fn () => abort(403, 'Este listing no es tuyo.'));

    $this->getJson('/api/test-403')->assertForbidden()->assertJsonPath('message', 'No tienes permiso para hacer esto.');
    $this->getJson('/api/test-403-custom')->assertForbidden()->assertJsonPath('message', 'Este listing no es tuyo.');
});

test('con sesión devuelve el usuario sin datos sensibles', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->withHeader('Origin', 'http://localhost:5173')
        ->getJson('/api/user')
        ->assertOk()
        ->assertExactJson(['data' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'birth_date' => $user->birth_date->toDateString(),
            'role' => 'user',
            'photo_url' => null,
            'bio' => null,
            'municipality' => [
                'id' => $user->municipality->id,
                'name' => $user->municipality->name,
                'province' => $user->municipality->province,
            ],
            'reputation' => ['average' => null, 'completed_exchanges' => 0],
            'unread_notifications' => 0,
            'created_at' => $user->created_at->toJSON(),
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
    ])->options('/api/user')
        ->assertNoContent()
        ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173')
        ->assertHeader('Access-Control-Allow-Credentials', 'true');
});

test('CORS no autoriza a otros orígenes', function () {
    $response = $this->withHeader('Origin', 'http://otra-web.test')->get('/api/health');

    expect($response->headers->get('Access-Control-Allow-Origin'))
        ->not->toBe('http://otra-web.test')
        ->not->toBe('*');
});
