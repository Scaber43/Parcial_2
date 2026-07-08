<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()    { return response()->json(Producto::all()); }
    public function store(Request $request)
    {
        $data = $request->validate(['nombre'=>'required','precio'=>'required|numeric','stock'=>'integer']);
        return response()->json(Producto::create($data), 201);
    }
    public function show(Producto $producto) { return response()->json($producto); }
    public function update(Request $request, Producto $producto)
    {
        $producto->update($request->all());
        return response()->json($producto);
    }
    public function destroy(Producto $producto)
    {
        $producto->delete();
        return response()->json(['mensaje'=>'Eliminado']);
    }
}
