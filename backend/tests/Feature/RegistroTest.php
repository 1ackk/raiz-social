<?php

use App\Models\Municipality;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->municipio = Municipality::factory()->create(['name' => 'Murcia']);

    $this->datos = [
        'nombre' => 'Lucía Martínez',
        'email' => 'lucia@example.com',
        'password' => 'hiedra-verde-22',
        'fecha_nacimiento' => '2001-05-20',
        'municipio_id' => $this->municipio->id,
        'acepta_privacidad' => true,
    ];

    $this->withHeader('Origin', 'http://localhost:5173');
});

test('crea la cuenta, inicia sesión y devuelve el usuario propio', function () {
    $this->freezeSecond();

    $respuesta = $this->postJson('/api/registro', $this->datos)->assertCreated();

    $usuario = User::sole();

    $respuesta->assertExactJson(['data' => [
        'id' => $usuario->id,
        'nombre' => 'Lucía Martínez',
        'email' => 'lucia@example.com',
        'fecha_nacimiento' => '2001-05-20',
        'rol' => 'usuario',
        'foto_url' => null,
        'descripcion' => null,
        'municipio' => ['id' => $this->municipio->id, 'nombre' => 'Murcia', 'provincia' => 'Murcia'],
        'reputacion' => ['media' => null, 'intercambios_completados' => 0],
        'notificaciones_no_leidas' => 0,
        'created_at' => now()->toJSON(),
    ]]);

    expect($usuario->privacy_accepted_at->equalTo(now()))->toBeTrue();

    $this->assertAuthenticatedAs($usuario, 'web');

    // Olvida al usuario en memoria: la siguiente petición lo lee de la sesión
    auth()->forgetGuards();
    $this->getJson('/api/usuario')->assertOk()->assertJsonPath('data.id', $usuario->id);
});

test('guarda la contraseña cifrada', function () {
    $this->postJson('/api/registro', $this->datos)->assertCreated();

    $guardada = User::sole()->password;

    expect($guardada)->not->toBe('hiedra-verde-22')
        ->and(Hash::check('hiedra-verde-22', $guardada))->toBeTrue();
});

test('nadie puede registrarse como moderador', function () {
    $this->postJson('/api/registro', [...$this->datos, 'rol' => 'moderador'])->assertCreated();

    expect(User::sole()->role)->toBe('usuario');
});

test('rechaza a los menores de 14 años y explica el motivo', function () {
    $this->travelTo('2027-01-15 12:00:00');

    $mensaje = 'Tienes que tener al menos 14 años para registrarte.';

    $this->postJson('/api/registro', [...$this->datos, 'fecha_nacimiento' => '2013-01-16'])
        ->assertUnprocessable()
        ->assertExactJson(['message' => $mensaje, 'errors' => ['fecha_nacimiento' => [$mensaje]]]);

    $this->assertDatabaseEmpty('users');
    $this->assertGuest('web');
});

test('acepta a quien cumple 14 años hoy, con la fecha de España', function () {
    // En España ya es día 15 aunque en UTC siga siendo 14
    $this->travelTo('2027-01-14 23:30:00');

    $this->postJson('/api/registro', [...$this->datos, 'fecha_nacimiento' => '2013-01-15'])->assertCreated();
});

test('un 29 de febrero no adelanta un día la edad mínima', function () {
    $this->travelTo('2028-02-29 12:00:00');

    $this->postJson('/api/registro', [...$this->datos, 'fecha_nacimiento' => '2014-03-01'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('fecha_nacimiento');
});

test('rechaza un correo ya registrado aunque cambien las mayúsculas', function () {
    User::factory()->create(['email' => 'lucia@example.com']);

    $this->postJson('/api/registro', [...$this->datos, 'email' => 'Lucia@Example.com'])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email', ['Ya hay una cuenta con este correo.']);

    $this->assertDatabaseCount('users', 1);
});

test('dos envíos a la vez con el mismo correo dan un 422, no un 500', function () {
    // El otro envío guarda la cuenta entre la validación y el alta de este
    $otra = User::factory()->make(['email' => 'lucia@example.com']);
    User::creating(function (User $usuario) use ($otra) {
        if ($usuario !== $otra) {
            $otra->save();
        }
    });

    $this->postJson('/api/registro', $this->datos)
        ->assertUnprocessable()
        ->assertJsonPath('errors.email', ['Ya hay una cuenta con este correo.']);

    $this->assertDatabaseCount('users', 1);
});

test('no crea la cuenta con datos no válidos', function (string $campo, mixed $valor) {
    $this->postJson('/api/registro', [...$this->datos, $campo => $valor])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors($campo);

    $this->assertDatabaseEmpty('users');
})->with([
    'sin nombre' => ['nombre', ''],
    'nombre de 61 caracteres' => ['nombre', str_repeat('a', 61)],
    'correo no válido' => ['email', 'lucia'],
    'contraseña de 7 caracteres' => ['password', 'hiedra7'],
    'fecha en otro formato' => ['fecha_nacimiento', '20/05/2001'],
    'fecha que no existe' => ['fecha_nacimiento', '2001-02-30'],
    'municipio que no existe' => ['municipio_id', 999999],
    'sin aceptar la privacidad' => ['acepta_privacidad', false],
]);

test('exige todos los campos y responde en español', function () {
    $this->postJson('/api/registro', [])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'El campo nombre es obligatorio. (y 5 errores más)')
        ->assertJsonPath('errors.password', ['El campo contraseña es obligatorio.'])
        ->assertJsonPath('errors.acepta_privacidad', ['Tienes que aceptar la política de privacidad para registrarte.'])
        ->assertOnlyJsonValidationErrors(array_keys($this->datos));
});
