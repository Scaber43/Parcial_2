<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        AuditoriaService::log('PRODUCTOS_LISTADOS');
        return response()->json(Producto::all());
    }

    public function store(Request $request)
    {
        $data     = $request->validate(['nombre' => 'required', 'precio' => 'required|numeric', 'stock' => 'integer']);
        $producto = Producto::create($data);
        AuditoriaService::log('PRODUCTO_CREADO', ['producto_id' => $producto->id, 'nombre' => $producto->nombre]);
        return response()->json($producto, 201);
    }

    public function destroy(Producto $producto)
    {
        AuditoriaService::log('PRODUCTO_ELIMINADO', ['producto_id' => $producto->id, 'nombre' => $producto->nombre]);
        AuditoriaService::security('PRODUCTO_ELIMINADO', 'info', ['producto_id' => $producto->id]);
        $producto->delete();
        return response()->json(['mensaje' => 'Eliminado']);
    }

    public function accesoDenegado()
    {
        AuditoriaService::security('ACCESO_DENEGADO', 'warning', ['ruta' => request()->fullUrl()]);
        return response()->json(['error' => 'Acceso denegado'], 403);
    }
}
