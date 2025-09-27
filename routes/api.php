<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/use App\Http\Controllers\Api\AuthController;

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rutas protegidas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('usuarios', App\Http\Controllers\Api\UsuarioController::class);
    Route::apiResource('tareas', App\Http\Controllers\Api\TareaController::class);
});


Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
