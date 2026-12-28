<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->user = User::factory()->create([
        'email' => 'lucia@example.com',
        'password' => Hash::make('hiedra-verde-22'),
    ]);

    $this->payload = ['email' => 'lucia@example.com', 'password' => 'hiedra-verde-22'];

    $this->withHeader('Origin', 'http://localhost:5173');
});

$invalidCredentials = [
    'message' => 'El correo o la contraseña no son correctos.',
    'code' => 'invalid_credentials',
];

$accountSuspended = [
    'message' => 'Un moderador ha suspendido tu cuenta.',
    'code' => 'account_suspended',
];

test('inicia sesión y devuelve el usuario propio', function () {
    $this->postJson('/api/login', $this->payload)
        ->assertOk()
        ->assertJsonPath('data.id', $this->user->id)
        ->assertJsonPath('data.email', 'lucia@example.com');

    // Olvida al usuario en memoria: la siguiente petición lo lee de la sesión
    auth()->forgetGuards();
    $this->getJson('/api/user')->assertOk()->assertJsonPath('data.id', $this->user->id);
});

test('el correo no distingue mayúsculas', function () {
    $this->postJson('/api/login', [...$this->payload, 'email' => 'Lucia@Example.com'])->assertOk();
});

test('cambia el identificador de la sesión al entrar', function () {
    $this->get('/sanctum/csrf-cookie');
    $previousId = session()->getId();

    $this->postJson('/api/login', $this->payload)->assertOk();

    expect(session()->getId())->not->toBe($previousId);
});

test('da el mismo error si falla el correo o la contraseña', function (array $change) use ($invalidCredentials) {
    $this->postJson('/api/login', [...$this->payload, ...$change])
        ->assertUnprocessable()
        ->assertExactJson($invalidCredentials);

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

test('informa de la suspensión y no deja entrar', function () use ($accountSuspended) {
    $this->user->forceFill(['suspended_at' => now()])->save();

    $this->postJson('/api/login', $this->payload)->assertForbidden()->assertExactJson($accountSuspended);

    $this->assertGuest('web');
});

test('sin la contraseña correcta no se sabe que la cuenta está suspendida', function () use ($invalidCredentials) {
    $this->user->forceFill(['suspended_at' => now()])->save();

    $this->postJson('/api/login', [...$this->payload, 'password' => 'otra-contraseña'])
        ->assertUnprocessable()
        ->assertExactJson($invalidCredentials);
});

test('bloquea un minuto tras 5 intentos fallidos', function () {
    foreach (range(1, 5) as $attempt) {
        $this->postJson('/api/login', [...$this->payload, 'password' => 'mal'])->assertUnprocessable();
    }

    $this->postJson('/api/login', $this->payload)
        ->assertTooManyRequests()
        ->assertHeader('Retry-After')
        ->assertJsonPath('message', 'Demasiados intentos. Espera un momento y vuelve a probar.');

    $this->travel(61)->seconds();

    $this->postJson('/api/login', $this->payload)->assertOk();
});

test('entrar bien pone a cero los intentos fallidos', function () {
    foreach (range(1, 2) as $round) {
        foreach (range(1, 4) as $attempt) {
            $this->postJson('/api/login', [...$this->payload, 'password' => 'mal'])->assertUnprocessable();
        }

        $this->postJson('/api/login', $this->payload)->assertOk();
    }
});

test('cierra la sesión y ya no se puede entrar en las rutas privadas', function () {
    $this->postJson('/api/login', $this->payload)->assertOk();
    $this->postJson('/api/logout')->assertNoContent();

    auth()->forgetGuards();
    $this->getJson('/api/user')->assertUnauthorized();
});

test('cerrar sesión sin haberla iniciado da 401', function () {
    $this->postJson('/api/logout')->assertUnauthorized();
});

test('si suspenden la cuenta con la sesión abierta, la cierra en la siguiente petición', function () use ($accountSuspended) {
    $this->postJson('/api/login', $this->payload)->assertOk();
    $this->user->forceFill(['suspended_at' => now()])->save();

    auth()->forgetGuards();
    $this->getJson('/api/user')->assertForbidden()->assertExactJson($accountSuspended);

    auth()->forgetGuards();
    $this->getJson('/api/user')->assertUnauthorized();
});
