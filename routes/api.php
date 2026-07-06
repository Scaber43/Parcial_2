<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductoController;

Route::post('/login', [AuthController::class, 'login']);
Route::get('/acceso-denegado', [ProductoController::class, 'accesoDenegado']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/cambiar-password', [AuthController::class, 'cambiarPassword']);
    Route::apiResource('productos', ProductoController::class);
});
