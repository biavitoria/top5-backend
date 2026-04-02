<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MusicaController;
use App\Http\Controllers\Api\AuthController;

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Públicas
Route::get('/musicas', [MusicaController::class, 'index']);
Route::get('/musicas/top5', [MusicaController::class, 'top5']);
Route::get('/musicas/outras', [MusicaController::class, 'outras']);

// Protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/musicas', [MusicaController::class, 'store']);
    Route::get('/musicas/pendentes', [MusicaController::class, 'pendentes']);
    Route::put('/musicas/{id}/aprovar', [MusicaController::class, 'aprovar']);
    Route::put('/musicas/{id}', [MusicaController::class, 'update']);
    Route::delete('/musicas/{id}', [MusicaController::class, 'destroy']);
});