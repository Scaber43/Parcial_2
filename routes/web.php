<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TwoFactorController;

Route::get('/', fn() => redirect('/login'));

Route::middleware('auth')->group(function () {
    Route::get('/perfil',         [TwoFactorController::class, 'perfil']);
    Route::post('/2fa/enable',    [TwoFactorController::class, 'enable']);
    Route::get('/2fa/qr',         [TwoFactorController::class, 'qr']);
    Route::post('/2fa/confirm',   [TwoFactorController::class, 'confirm']);
    Route::post('/2fa/disable',   [TwoFactorController::class, 'disable']);
    Route::get('/2fa/recovery',   [TwoFactorController::class, 'recoveryCodes']);
});
