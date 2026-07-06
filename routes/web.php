<?php
use Illuminate\Support\Facades\Route;
use App\Models\Comentario;
use Illuminate\Http\Request;

// Página principal - formulario seguro con CSRF
Route::get('/', function () {
    $comentarios = Comentario::all();
    return view('comentarios', compact('comentarios'));
});

// Guardar comentario con CSRF
Route::post('/comentarios', function (Request $request) {
    $validated = $request->validate([
        'autor'     => 'required|string|max:100',
        'contenido' => 'required|string|max:1000',
    ]);
    $validated['contenido'] = strip_tags($validated['contenido']);
    Comentario::create($validated);
    return redirect('/')->with('success', 'Comentario guardado correctamente');
});

// Ruta de prueba XSS sin protección (solo para demostración)
Route::get('/xss-demo', function (Request $request) {
    $input = $request->query('input', '');
    return view('xss-demo', compact('input'));
});

// Ruta sin CSRF para demostrar error 419
Route::get('/sin-csrf', function () {
    return view('sin-csrf');
});
