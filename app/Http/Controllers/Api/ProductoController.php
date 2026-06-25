<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        if (!$request->user()->tokenCan('ver')) {
            return response()->json(['mensaje' => 'Sin permiso: necesitas ability "ver"'], 403);
        }
        return response()->json(Producto::all(), 200);
    }

    public function store(Request $request)
    {
        if (!$request->user()->tokenCan('crear')) {
            return response()->json(['mensaje' => 'Sin permiso: necesitas ability "crear"'], 403);
        }
        $data = $request->validate([
            'nombre'  => 'required|string|max:150',
            'precio'  => 'required|numeric|min:0',
            'stock'   => 'integer|min:0',
        ]);
        $producto = Producto::create($data);
        return response()->json($producto, 201);
    }

    public function show(Request $request, Producto $producto)
    {
        if (!$request->user()->tokenCan('ver')) {
            return response()->json(['mensaje' => 'Sin permiso: necesitas ability "ver"'], 403);
        }
        return response()->json($producto);
    }

    public function update(Request $request, Producto $producto)
    {
        if (!$request->user()->tokenCan('editar')) {
            return response()->json(['mensaje' => 'Sin permiso: necesitas ability "editar"'], 403);
        }
        $producto->update($request->all());
        return response()->json($producto);
    }

    public function destroy(Request $request, Producto $producto)
    {
        if (!$request->user()->tokenCan('eliminar')) {
            return response()->json(['mensaje' => 'Sin permiso: necesitas ability "eliminar"'], 403);
        }
        $producto->delete();
        return response()->json(['mensaje' => 'Eliminado'], 200);
    }
}
