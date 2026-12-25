<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->usuario = User::factory()->create([
        'email' => 'lucia@example.com',
        'password' => Hash::make('hiedra-verde-22'),
    ]);

    $this->datos = ['email' => 'lucia@example.com', 'password' => 'hiedra-verde-22'];

    $this->withHeader('Origin', 'http://localhost:5173');
});

$incorrectas = [
    'message' => 'El correo o la contraseña no son correctos.',
    'codigo' => 'credenciales_incorrectas',
];

$suspendida = [
    'message' => 'Un moderador ha suspendido tu cuenta.',
    'codigo' => 'cuenta_suspendida',
];

test('inicia sesión y devuelve el usuario propio', function () {
    $this->postJson('/api/login', $this->datos)
        ->assertOk()
        ->assertJsonPath('data.id', $this->usuario->id)
        ->assertJsonPath('data.email', 'lucia@example.com');

    // Olvida al usuario en memoria: la siguiente petición lo lee de la sesión
    auth()->forgetGuards();
    $this->getJson('/api/usuario')->assertOk()->assertJsonPath('data.id', $this->usuario->id);
});

test('el correo no distingue mayúsculas', function () {
    $this->postJson('/api/login', [...$this->datos, 'email' => 'Lucia@Example.com'])->assertOk();
});

test('cambia el identificador de la sesión al entrar', function () {
    $this->get('/sanctum/csrf-cookie');
    $anterior = session()->getId();

    $this->postJson('/api/login', $this->datos)->assertOk();

    expect(session()->getId())->not->toBe($anterior);
});

test('da el mismo error si falla el correo o la contraseña', function (array $cambio) use ($incorrectas) {
    $this->postJson('/api/login', [...$this->datos, ...$cambio])
        ->assertUnprocessable()
        ->assertExactJson($incorrectas);

    $this->assertGuest('web');
})->with([
    'contraseña incorrecta' => [['password' => 'otra-contraseña']],
    'correo sin cuenta' => [['email' => 'nadie@example.com']],
]);

test('exige el correo y la contraseña', function () {
    $this->postJson('/api/login', [])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors(['email', 'password']);
});

test('informa de la suspensión y no deja entrar', function () use ($suspendida) {
    $this->usuario->forceFill(['suspendido_at' => now()])->save();

    $this->postJson('/api/login', $this->datos)->assertForbidden()->assertExactJson($suspendida);

    $this->assertGuest('web');
});

test('sin la contraseña correcta no se sabe que la cuenta está suspendida', function () use ($incorrectas) {
    $this->usuario->forceFill(['suspendido_at' => now()])->save();

    $this->postJson('/api/login', [...$this->datos, 'password' => 'otra-contraseña'])
        ->assertUnprocessable()
        ->assertExactJson($incorrectas);
});

test('bloquea un minuto tras 5 intentos fallidos', function () {
    foreach (range(1, 5) as $intento) {
        $this->postJson('/api/login', [...$this->datos, 'password' => 'mal'])->assertUnprocessable();
    }

    $this->postJson('/api/login', $this->datos)
        ->assertTooManyRequests()
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiados intentos. Espera un momento y vuelve a probar.');

    $this->travel(61)->seconds();

    $this->postJson('/api/login', $this->datos)->assertOk();
});

test('entrar bien pone a cero los intentos fallidos', function () {
    foreach (range(1, 2) as $vuelta) {
        foreach (range(1, 4) as $intento) {
            $this->postJson('/api/login', [...$this->datos, 'password' => 'mal'])->assertUnprocessable();
        }

        $this->postJson('/api/login', $this->datos)->assertOk();
    }
});

test('cierra la sesión y ya no se puede entrar en las rutas privadas', function () {
    $this->postJson('/api/login', $this->datos)->assertOk();
    $this->postJson('/api/logout')->assertNoContent();

    auth()->forgetGuards();
    $this->getJson('/api/usuario')->assertUnauthorized();
});

test('cerrar sesión sin haberla iniciado da 401', function () {
    $this->postJson('/api/logout')->assertUnauthorized();
});

test('si suspenden la cuenta con la sesión abierta, la cierra en la siguiente petición', function () use ($suspendida) {
    $this->postJson('/api/login', $this->datos)->assertOk();
    $this->usuario->forceFill(['suspendido_at' => now()])->save();

    auth()->forgetGuards();
    $this->getJson('/api/usuario')->assertForbidden()->assertExactJson($suspendida);

    auth()->forgetGuards();
    $this->getJson('/api/usuario')->assertUnauthorized();
});
