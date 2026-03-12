<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\PublicMenuController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| El grupo 'api' ya trae por defecto en Kernel.php:
|   - throttle:60,1  → máximo 60 requests por minuto por IP (anti-bots)
|   - bindings       → route model binding
|
| CORS está configurado en config/cors.php
| Solo permite requests desde menu.tudominio.com (y localhost en dev)
|
*/

// --- MENÚ PÚBLICO (sin autenticación) ---
// Usado por el frontend React cuando el cliente escanea el QR.
// Throttle adicional más estricto para esta ruta: 30 req/min por IP.
Route::get('/menu/{slug}', [PublicMenuController::class, 'show'])
    ->middleware('throttle:30,1')
    ->name('api.menu.show');


// --- RUTAS PRIVADAS (con autenticación) ---
Route::middleware('auth:api')->group(function () {
    Route::get('/user', fn(Request $request) => $request->user());
});
