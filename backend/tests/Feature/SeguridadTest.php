<?php

use App\Http\Middleware\ComprobarCuentaActiva;
use App\Models\FotoListing;
use App\Models\Listing;
use App\Models\TipoPlanta;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Route as Ruta;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/**
 * Las únicas rutas que se pueden usar sin sesión. Añadir una aquí es decidir
 * que la vea cualquiera.
 */
const RUTAS_PUBLICAS = [
    'health', 'registro', 'login', 'municipios.index', 'tipos-planta.index', 'listings.show',
];

test('toda ruta de la API que no sea pública exige sesión y cuenta activa', function () {
    $sinProteger = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (Ruta $ruta) => str_starts_with($ruta->uri(), 'api/'))
        ->reject(fn (Ruta $ruta) => in_array($ruta->getName(), RUTAS_PUBLICAS, true))
        ->reject(fn (Ruta $ruta) => array_diff(
            ['auth:sanctum', ComprobarCuentaActiva::class],
            $ruta->gatherMiddleware(),
        ) === [])
        ->map(fn (Ruta $ruta) => implode('|', $ruta->methods()).' '.$ruta->uri())
        ->values()
        ->all();

    expect($sinProteger)->toBe([]);
});

test('una petición de la SPA sin el token CSRF se rechaza', function () {
    // Laravel no comprueba el token en el entorno de tests
    $this->app['env'] = 'local';

    $this->actingAs(User::factory()->create())
        ->withHeader('Origin', 'http://localhost:5173')
        ->postJson('/api/logout')
        ->assertStatus(419);
});

test('un error interno no enseña detalles en producción', function () {
    config(['app.debug' => false]);
    Route::get('/api/prueba-500', fn () => throw new RuntimeException('SQL: select * from users'));

    $this->getJson('/api/prueba-500')
        ->assertInternalServerError()
        ->assertExactJson(['message' => __('errores.500')]);
});

test('si falla la base de datos al publicar no quedan fotos sueltas', function () {
    Storage::fake('public');
    FotoListing::creating(fn () => throw new RuntimeException('Fallo de la base de datos'));

    $this->actingAs(User::factory()->create())
        ->postJson('/api/listings', [
            'tipo' => 'ofrezco',
            'formato' => 'esqueje',
            'especie' => 'Monstera deliciosa',
            'tipo_planta_id' => TipoPlanta::factory()->create()->id,
            'descripcion' => 'Esqueje enraizado en agua.',
            'fotos' => [UploadedFile::fake()->image('foto.jpg')],
        ])
        ->assertInternalServerError();

    expect(Listing::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});
