<?php

use App\Http\Middleware\EnsureAccountIsActive;
use App\Models\Listing;
use App\Models\ListingPhoto;
use App\Models\PlantType;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Route as RoutingRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/**
 * Las únicas rutas que se pueden usar sin sesión. Añadir una aquí es decidir
 * que la vea cualquiera.
 */
const PUBLIC_ROUTES = [
    'health', 'register', 'login', 'municipalities.index', 'plant-types.index', 'listings.show',
];

test('toda ruta de la API que no sea pública exige sesión y cuenta activa', function () {
    $unprotected = collect(Route::getRoutes()->getRoutes())
        ->filter(fn (RoutingRoute $route) => str_starts_with($route->uri(), 'api/'))
        ->reject(fn (RoutingRoute $route) => in_array($route->getName(), PUBLIC_ROUTES, true))
        ->reject(fn (RoutingRoute $route) => array_diff(
            ['auth:sanctum', EnsureAccountIsActive::class],
            $route->gatherMiddleware(),
        ) === [])
        ->map(fn (RoutingRoute $route) => implode('|', $route->methods()).' '.$route->uri())
        ->values()
        ->all();

    expect($unprotected)->toBe([]);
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
    Route::get('/api/test-500', fn () => throw new RuntimeException('SQL: select * from users'));

    $this->getJson('/api/test-500')
        ->assertInternalServerError()
        ->assertExactJson(['message' => __('errors.500')]);
});

test('si falla la base de datos al publicar no quedan fotos sueltas', function () {
    Storage::fake('public');
    ListingPhoto::creating(fn () => throw new RuntimeException('Fallo de la base de datos'));

    $this->actingAs(User::factory()->create())
        ->postJson('/api/listings', [
            'type' => 'offer',
            'format' => 'cutting',
            'species' => 'Monstera deliciosa',
            'plant_type_id' => PlantType::factory()->create()->id,
            'description' => 'Esqueje enraizado en agua.',
            'photos' => [UploadedFile::fake()->image('foto.jpg')],
        ])
        ->assertInternalServerError();

    expect(Listing::count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});
