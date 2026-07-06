<?php
namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductoController extends Controller
{
    // Busqueda SEGURA con Eloquent
    public function buscarSeguro(Request $request)
    {
        $query = Producto::query();
        if ($request->filled('nombre')) {
            $query->where('nombre', 'LIKE', '%' . $request->nombre . '%');
        }
        if ($request->filled('precio_max')) {
            $query->where('precio', '<=', (float)$request->precio_max);
        }
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }
        $productos = $query->get();
        $sql = $query->toSql();
        return view('productos.seguro', compact('productos', 'sql'));
    }

    // Busqueda VULNERABLE (solo demo educativa con SQLite safe)
    public function buscarVulnerable(Request $request)
    {
        $nombre = $request->input('nombre', '');
        // Simulamos el query vulnerable sin ejecutarlo realmente
        $sql_vulnerable = "SELECT * FROM productos WHERE nombre = '" . $nombre . "'";
        // Ejecutamos de forma segura para demo
        $productos = Producto::where('nombre', 'LIKE', '%' . $nombre . '%')->get();
        return view('productos.vulnerable', compact('productos', 'sql_vulnerable', 'nombre'));
    }

    // Demo Query Builder seguro vs vulnerable
    public function demo()
    {
        $ejemplos = [
            [
                'tipo'   => 'VULNERABLE',
                'codigo' => 'DB::raw("SELECT * FROM productos WHERE nombre = \'$nombre\'")',
                'razon'  => 'Concatena directamente el input del usuario. Un atacante puede inyectar SQL arbitrario.',
            ],
            [
                'tipo'   => 'SEGURO',
                'codigo' => 'Producto::where("nombre", $nombre)->get()',
                'razon'  => 'Eloquent usa PDO prepared statements internamente. Los valores se pasan como parametros separados.',
            ],
            [
                'tipo'   => 'SEGURO',
                'codigo' => 'DB::select("SELECT * FROM productos WHERE nombre = ?", [$nombre])',
                'razon'  => 'Query Builder con binding parametrizado. El ? nunca se concatena directamente.',
            ],
            [
                'tipo'   => 'VULNERABLE',
                'codigo' => 'DB::statement("DELETE FROM logs WHERE user=" . $uid)',
                'razon'  => 'Concatenacion directa de variable. Permite inyeccion y borrado arbitrario de datos.',
            ],
            [
                'tipo'   => 'SEGURO',
                'codigo' => 'Producto::whereRaw("nombre = ?", [$nombre])->get()',
                'razon'  => 'whereRaw con binding es seguro. El parametro se escapa antes de ejecutarse.',
            ],
        ];
        return view('productos.demo', compact('ejemplos'));
    }
}
