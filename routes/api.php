<?php

use App\Http\Controllers\ApiPaqueteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas API
|--------------------------------------------------------------------------
| Aquí se registran las rutas para la API de la aplicación.
| Estas rutas son 'stateless' y están asignadas al grupo de middleware 'api'.
*/

/* 
 * Ejemplo de ruta protegida por Sanctum (comentada por defecto).
 * Route::get('/user', function (Request $request) {
 *    return $request->user();
 * })->middleware('auth:sanctum');
 */

// Recurso de API para Paquetes (index, show, store...).
// Crea automáticamente rutas como GET /api/paquete, POST /api/paquete, etc.
Route::apiResource('paquete', ApiPaqueteController::class)->names('apipaquete');

// Ruta específica para la prueba de Guzzle (llamada externa).
Route::get('guzzle/{id?}', [ApiPaqueteController::class, 'guzzle'])->name('apipaquete.guzzle');