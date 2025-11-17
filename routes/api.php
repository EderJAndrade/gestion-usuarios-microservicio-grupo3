
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

// Rutas públicas
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Rutas protegidas por Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    // Ejemplo: ruta que solo admin o editor puede usar
    Route::get('admin-area', function (Request $request) {
        return response()->json(['message' => 'Bienvenido al área administrativa']);
    })->middleware('role:admin|editor');

    // Ejemplo: ruta solo admin
    Route::get('only-admin', function (Request $request) {
        return response()->json(['message' => 'Área solo para administradores']);
    })->middleware('role:admin');
});

