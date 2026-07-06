@extends('layout')
@section('content')
<div class="max-w-3xl">
    <div class="mb-10">
        <span class="badge text-green-400 bg-green-950 border border-green-800 px-2 py-1 rounded">Eloquent ORM</span>
        <h1 class="text-3xl font-bold text-white mt-3">Busqueda Segura</h1>
        <p class="text-gray-400 mt-1">Consultas parametrizadas con Eloquent. Inmune a SQL Injection.</p>
    </div>

    <div class="glass rounded-2xl p-6 mb-6">
        <form method="GET" action="/seguro" class="flex flex-col gap-4">
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-300 text-xs font-medium mb-2">Nombre</label>
                    <input type="text" name="nombre" value="{{ request('nombre') }}"
                        class="input-field w-full rounded-xl px-4 py-2.5 text-white text-sm"
                        placeholder="Buscar...">
                </div>
                <div>
                    <label class="block text-gray-300 text-xs font-medium mb-2">Precio max</label>
                    <input type="number" name="precio_max" value="{{ request('precio_max') }}"
                        class="input-field w-full rounded-xl px-4 py-2.5 text-white text-sm"
                        placeholder="0.00">
                </div>
                <div>
                    <label class="block text-gray-300 text-xs font-medium mb-2">Categoria</label>
                    <input type="text" name="categoria" value="{{ request('categoria') }}"
                        class="input-field w-full rounded-xl px-4 py-2.5 text-white text-sm"
                        placeholder="Electronica...">
                </div>
            </div>
            <button type="submit" class="bg-green-700 hover:bg-green-600 text-white font-semibold py-2.5 rounded-xl text-sm transition">
                Buscar con Eloquent
            </button>
        </form>
    </div>

    @if(request()->hasAny(['nombre','precio_max','categoria']))
    <div class="bg-gray-900 rounded-xl px-4 py-3 mb-6">
        <p class="text-xs text-gray-500 mb-1 badge">Query generado (seguro)</p>
        <p class="font-mono text-green-400 text-xs break-all">{{ $sql }}</p>
    </div>
    @endif

    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-800">
                    <th class="text-left text-gray-400 font-medium px-6 py-4">Nombre</th>
                    <th class="text-left text-gray-400 font-medium px-6 py-4">Categoria</th>
                    <th class="text-left text-gray-400 font-medium px-6 py-4">Precio</th>
                    <th class="text-left text-gray-400 font-medium px-6 py-4">Stock</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $p)
                <tr class="border-b border-gray-800 hover:bg-white hover:bg-opacity-5 transition">
                    <td class="px-6 py-4 text-white font-medium">{{ $p->nombre }}</td>
                    <td class="px-6 py-4 text-gray-400">{{ $p->categoria }}</td>
                    <td class="px-6 py-4 text-green-400">${{ number_format($p->precio, 2) }}</td>
                    <td class="px-6 py-4 text-gray-300">{{ $p->stock }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-600">Sin resultados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
