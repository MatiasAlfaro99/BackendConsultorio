<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\SolicitudController;
use App\Http\Controllers\Api\V1\ComunicadoController;
use App\Http\Controllers\Api\V1\EventoController;
// Rutas Públicas
Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Rutas Protegidas
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    // Módulo Solicitudes (CRUD + Acciones de Negocio)
    Route::post('/solicitudes-permiso', [SolicitudController::class, 'store']);
    Route::get('/solicitudes-permiso', [SolicitudController::class, 'index']);
    Route::get('/comunicados', [ComunicadoController::class, 'index']);
    Route::post('/comunicados', [ComunicadoController::class, 'store']);
    Route::get('/eventos', [EventoController::class, 'index']);  // Ver calendario
    Route::post('/eventos', [EventoController::class, 'store']); // Crear evento
    // Acciones de Aprobación (Rutas semánticas)
    Route::patch('/solicitudes-permiso/{id}/aprobar-jefe', [SolicitudController::class, 'aprobarJefe']);
    Route::patch('/solicitudes-permiso/{id}/aprobar-director', [SolicitudController::class, 'aprobarDirector']);
    Route::patch('/solicitudes-permiso/{id}/rechazar', [SolicitudController::class, 'rechazar']);
});
