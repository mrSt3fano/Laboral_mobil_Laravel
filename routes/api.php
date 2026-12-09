<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\JSON;
use App\Http\Controllers\Postulaciones;
use App\Http\Controllers\Publicar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/trabajos/{id}/postulaciones', [Postulaciones::class, 'byTrabajo']);
    
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/trabajos', [JSON::class, 'show']);
    Route::post('/trabajos', [Publicar::class, 'store']);

    Route::get('/postulaciones', [Postulaciones::class, 'index']);
    Route::post('/postulaciones', [Postulaciones::class, 'store']);

    Route::patch('/profile', [ProfileController::class, 'update']);
    Route::put('/password', [ProfileController::class, 'updatePassword']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
});