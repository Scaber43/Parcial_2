<?php

use Illuminate\Support\Facades\Route;

// Ruta movil (sin middleware para no hacer loop)
Route::get('/movil', function () {
    return view('movil');
})->name('movil');

// 3 rutas con SoloCelular
Route::get('/', function () {
    return view('inicio');
})->middleware('solo.celular');

Route::get('/ruta2', function () {
    return response()->json(['pagina' => 'Ruta 2', 'middleware' => 'SoloCelular activo']);
})->middleware('solo.celular');

Route::get('/ruta3', function () {
    return response()->json(['pagina' => 'Ruta 3', 'middleware' => 'SoloCelular activo']);
})->middleware('solo.celular');

// Ruta admin (requiere rol admin)
Route::get('/admin/panel', function () {
    return view('admin.panel');
})->middleware('verificar.rol:admin')->name('admin.panel');

// Rutas editor
Route::middleware(['auth', 'verificar.rol:editor'])->group(function () {
    Route::get('/editor/articulos', function () {
        return view('editor.articulos');
    });
});
