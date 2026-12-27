<?php

use App\Models\Municipality;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->municipality = Municipality::factory()->create(['name' => 'Murcia']);

    $this->payload = [
        'name' => 'Lucía Martínez',
        'email' => 'lucia@example.com',
        'password' => 'hiedra-verde-22',
        'birth_date' => '2001-05-20',
        'municipality_id' => $this->municipality->id,
        'privacy_accepted' => true,
    ];

    $this->withHeader('Origin', 'http://localhost:5173');
});

test('crea la cuenta, inicia sesión y devuelve el usuario propio', function () {
    $this->freezeSecond();

    $response = $this->postJson('/api/register', $this->payload)->assertCreated();

    $user = User::sole();

    $response->assertExactJson(['data' => [
        'id' => $user->id,
        'name' => 'Lucía Martínez',
        'email' => 'lucia@example.com',
        'birth_date' => '2001-05-20',
        'role' => 'user',
        'photo_url' => null,
        'bio' => null,
        'municipality' => ['id' => $this->municipality->id, 'name' => 'Murcia', 'province' => 'Murcia'],
        'reputation' => ['average' => null, 'completed_exchanges' => 0],
        'unread_notifications' => 0,
        'created_at' => now()->toJSON(),
    ]]);

    expect($user->privacy_accepted_at->equalTo(now()))->toBeTrue();

    $this->assertAuthenticatedAs($user, 'web');

    // Olvida al usuario en memoria: la siguiente petición lo lee de la sesión
    auth()->forgetGuards();
    $this->getJson('/api/user')->assertOk()->assertJsonPath('data.id', $user->id);
});

test('guarda la contraseña cifrada', function () {
    $this->postJson('/api/register', $this->payload)->assertCreated();

    $stored = User::sole()->password;

    expect($stored)->not->toBe('hiedra-verde-22')
        ->and(Hash::check('hiedra-verde-22', $stored))->toBeTrue();
});

test('nadie puede registrarse como moderador', function () {
    $this->postJson('/api/register', [...$this->payload, 'role' => 'moderator'])->assertCreated();

    expect(User::sole()->role)->toBe('user');
});

test('rechaza a los menores de 14 años y explica el motivo', function () {
    $this->travelTo('2027-01-15 12:00:00');

    $message = 'Tienes que tener al menos 14 años para registrarte.';

    $this->postJson('/api/register', [...$this->payload, 'birth_date' => '2013-01-16'])
        ->assertUnprocessable()
        ->assertExactJson(['message' => $message, 'errors' => ['birth_date' => [$message]]]);

    $this->assertDatabaseEmpty('users');
    $this->assertGuest('web');
});

test('acepta a quien cumple 14 años hoy, con la fecha de España', function () {
    // En España ya es día 15 aunque en UTC siga siendo 14
    $this->travelTo('2027-01-14 23:30:00');

    $this->postJson('/api/register', [...$this->payload, 'birth_date' => '2013-01-15'])->assertCreated();
});

test('un 29 de febrero no adelanta un día la edad mínima', function () {
    $this->travelTo('2028-02-29 12:00:00');

    $this->postJson('/api/register', [...$this->payload, 'birth_date' => '2014-03-01'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('birth_date');
});

test('rechaza un correo ya registrado aunque cambien las mayúsculas', function () {
    User::factory()->create(['email' => 'lucia@example.com']);

    $this->postJson('/api/register', [...$this->payload, 'email' => 'Lucia@Example.com'])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email', ['Ya hay una cuenta con este correo.']);

    $this->assertDatabaseCount('users', 1);
});

test('dos envíos a la vez con el mismo correo dan un 422, no un 500', function () {
    // El otro envío guarda la cuenta entre la validación y el alta de este
    $other = User::factory()->make(['email' => 'lucia@example.com']);
    User::creating(function (User $user) use ($other) {
        if ($user !== $other) {
            $other->save();
        }
    });

    $this->postJson('/api/register', $this->payload)
        ->assertUnprocessable()
        ->assertJsonPath('errors.email', ['Ya hay una cuenta con este correo.']);

    $this->assertDatabaseCount('users', 1);
});

test('no crea la cuenta con datos no válidos', function (string $field, mixed $value) {
    $this->postJson('/api/register', [...$this->payload, $field => $value])
        ->assertUnprocessable()
        ->assertOnlyJsonValidationErrors($field);

    $this->assertDatabaseEmpty('users');
})->with([
    'sin nombre' => ['name', ''],
    'nombre de 61 caracteres' => ['name', str_repeat('a', 61)],
    'correo no válido' => ['email', 'lucia'],
    'contraseña de 7 caracteres' => ['password', 'hiedra7'],
    'fecha en otro formato' => ['birth_date', '20/05/2001'],
    'fecha que no existe' => ['birth_date', '2001-02-30'],
    'municipio que no existe' => ['municipality_id', 999999],
    'sin aceptar la privacidad' => ['privacy_accepted', false],
]);

test('exige todos los campos y responde en español', function () {
    $this->postJson('/api/register', [])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'El campo nombre es obligatorio. (y 5 errores más)')
        ->assertJsonPath('errors.password', ['El campo contraseña es obligatorio.'])
        ->assertJsonPath('errors.privacy_accepted', ['Tienes que aceptar la política de privacidad para registrarte.'])
        ->assertOnlyJsonValidationErrors(array_keys($this->payload));
});
