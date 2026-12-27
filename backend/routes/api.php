<?php

use App\Http\Controllers\HealthController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\MunicipalityController;
use App\Http\Controllers\PlantTypeController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureAccountIsActive;
use Illuminate\Support\Facades\Route;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

// Sin sesión: se guarda en la base de datos y /health debe responder aunque esta falle
Route::get('/health', HealthController::class)
    ->withoutMiddleware(EnsureFrontendRequestsAreStateful::class)
    ->name('health');

Route::post('/register', [RegisterController::class, 'store'])->name('register');
Route::post('/login', [SessionController::class, 'store'])->name('login');
Route::get('/municipalities', [MunicipalityController::class, 'index'])->name('municipalities.index');
Route::get('/plant-types', [PlantTypeController::class, 'index'])->name('plant-types.index');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->whereNumber('listing')->name('listings.show');

// Rutas privadas: con sesión y con la cuenta activa
Route::middleware(['auth:sanctum', EnsureAccountIsActive::class])->group(function () {
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');
    Route::get('/user', [UserController::class, 'show'])->name('user.show');

    Route::get('/user/listings', [ListingController::class, 'mine'])->name('user.listings');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::post('/listings/{listing}/withdraw', [ListingController::class, 'withdraw'])->whereNumber('listing')->name('listings.withdraw');

    Route::post('/listings/{listing}/proposals', [ProposalController::class, 'store'])->whereNumber('listing')->name('proposals.store');
    Route::get('/proposals', [ProposalController::class, 'index'])->name('proposals.index');
    Route::get('/proposals/{proposal}', [ProposalController::class, 'show'])->whereNumber('proposal')->name('proposals.show');
});
