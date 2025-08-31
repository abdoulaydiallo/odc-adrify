<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Api\AuthController;

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées par Sanctum et rôles
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::get('/logout', [AuthController::class, 'logout']);

    Route::get('addresses/search', [AddressController::class, 'search']);
    Route::apiResource('addresses', AddressController::class);
});
