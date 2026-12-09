<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostulacionController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\TrabajoController;
use App\Http\Controllers\Api\UserAdminController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [ProfileController::class, 'show']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Trabajos
    Route::get('/trabajos', [TrabajoController::class, 'index']);
    Route::post('/trabajos', [TrabajoController::class, 'store']);
    Route::put('/trabajos/{id}', [TrabajoController::class, 'update']);
    Route::patch('/trabajos/{id}/estado', [TrabajoController::class, 'toggleEstado']);
    Route::delete('/trabajos/{id}', [TrabajoController::class, 'destroy']);

    // Postulaciones
    Route::get('/postulaciones', [PostulacionController::class, 'index']);
    Route::post('/postulaciones', [PostulacionController::class, 'store']);
    Route::get('/trabajos/{id}/postulaciones', [PostulacionController::class, 'byTrabajo']);
    Route::patch('/postulaciones/{id}/estado', [PostulacionController::class, 'updateEstado']);

    // Perfil
    Route::patch('/profile', [ProfileController::class, 'update']);
    Route::put('/password', [ProfileController::class, 'updatePassword']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);

    // Gestión de usuarios (Solo Rol 1)
    Route::get('/usuarios', [UserAdminController::class, 'index']);
    Route::patch('/usuarios/{id}', [UserAdminController::class, 'update']);
});