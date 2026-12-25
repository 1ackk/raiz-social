<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\MunicipioController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

// Sin sesión: se guarda en la base de datos y /health debe responder aunque esta falle
Route::get('/health', HealthController::class)
    ->withoutMiddleware(EnsureFrontendRequestsAreStateful::class)
    ->name('health');

Route::post('/registro', [RegistroController::class, 'store'])->name('registro');
Route::get('/municipios', [MunicipioController::class, 'index'])->name('municipios.index');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/usuario', [UsuarioController::class, 'show'])->name('usuario.show');
});
