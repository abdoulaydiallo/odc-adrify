<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AddressGuestController;
use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\V1\AddressFavoriteController;

// -------------------------
// Auth
// -------------------------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// -------------------------
// Routes protégées par Sanctum
// -------------------------
Route::middleware(['auth:sanctum'])->group(function () {

    // Profil et déconnexion
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::get('/logout', [AuthController::class, 'logout']);

    // Adresses : fonctionnalités spécifiques
    Route::get('addresses/map', [AddressController::class, 'getUserAddresses']);              // Cartographie
    Route::get('addresses/search', [AddressController::class, 'search']);       // Recherche dynamique
    Route::get('addresses/{id}/share', [AddressController::class, 'share']);   // Partage
    Route::post('addresses/{id}/validate', [AddressController::class, 'validateAddress']); // Validation GPS / workflow

    // CRUD classique via apiResource
    Route::apiResource('addresses', AddressController::class);

    // Favoris
    Route::get('/favorites', [AddressFavoriteController::class, 'index']);
    Route::post('/favorites/{id}', [AddressFavoriteController::class, 'store']);
    Route::delete('/favorites/{id}', [AddressFavoriteController::class, 'destroy']);
});

// -------------------------
// Routes publiques pour les invités
// -------------------------
Route::prefix('guest')->group(function () {
    Route::get('addresses/{share_code}', [AddressGuestController::class, 'show']);    // Voir adresse via share_code   
    Route::get('addresses/{share_code}/route', [AddressGuestController::class, 'route']); // Calcul d'itinéraire via share_code
});
