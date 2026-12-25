<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\MunicipioController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use App\Http\Middleware\ComprobarCuentaActiva;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

// Sin sesión: se guarda en la base de datos y /health debe responder aunque esta falle
Route::get('/health', HealthController::class)
    ->withoutMiddleware(EnsureFrontendRequestsAreStateful::class)
    ->name('health');

Route::post('/registro', [RegistroController::class, 'store'])->name('registro');
Route::post('/login', [SesionController::class, 'store'])->name('login');
Route::get('/municipios', [MunicipioController::class, 'index'])->name('municipios.index');

// Rutas privadas: con sesión y con la cuenta activa
Route::middleware(['auth:sanctum', ComprobarCuentaActiva::class])->group(function () {
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');
    Route::get('/usuario', [UsuarioController::class, 'show'])->name('usuario.show');
});
