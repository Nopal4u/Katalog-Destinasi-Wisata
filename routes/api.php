<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DestinationController;
use Illuminate\Support\Facades\Route;

// Route publik untuk registrasi dan login (dibatasi 10 request per menit).
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Route profil dan logout membutuhkan Bearer token Sanctum.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Endpoint destinasi yang dapat diakses tanpa autentikasi.
Route::apiResource('destinations', DestinationController::class)->only(['index', 'show']);

// Endpoint destinasi yang membutuhkan autentikasi (store, update PUT/PATCH, destroy).
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('destinations', DestinationController::class)->only(['store', 'update', 'destroy']);
});
