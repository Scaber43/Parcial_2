<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function() { return redirect('/demo'); });
Route::get('/demo', [ProductoController::class, 'demo']);
Route::get('/seguro', [ProductoController::class, 'buscarSeguro']);
Route::get('/vulnerable', [ProductoController::class, 'buscarVulnerable']);
