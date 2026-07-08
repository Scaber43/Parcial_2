<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductoController;

// Login con rate limit estricto
Route::middleware('throttle:login')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

// Reset password con limite sensible (3/hora)
Route::middleware('throttle:sensible')->group(function () {
    Route::post('/password/reset', [AuthController::class, 'resetPassword']);
});

// Status del rate limit
Route::get('/rate-limit-status', [AuthController::class, 'rateLimitStatus']);

// API protegida con rate limit
Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('productos', ProductoController::class);
});
