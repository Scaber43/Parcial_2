@extends('layout')
@section('content')
<div class="max-w-3xl">
    <div class="mb-10">
        <span class="badge text-red-400 bg-red-950 border border-red-800 px-2 py-1 rounded">Vulnerable</span>
        <h1 class="text-3xl font-bold text-white mt-3">Demo Codigo Vulnerable</h1>
        <p class="text-gray-400 mt-1">Visualizacion de como se veria un query vulnerable sin proteccion.</p>
    </div>

    <div class="border border-red-900 bg-red-950 bg-opacity-20 rounded-xl px-5 py-4 mb-6">
        <p class="text-red-300 text-sm">Este es un entorno controlado. El query vulnerable se muestra para fines educativos pero no se ejecuta directamente.</p>
    </div>

    <div class="glass rounded-2xl p-6 mb-6">
        <form method="GET" action="/vulnerable" class="flex gap-4">
            <input type="text" name="nombre" value="{{ request('nombre') }}"
                class="input-field flex-1 rounded-xl px-4 py-2.5 text-white text-sm"
                placeholder="Escribe un nombre o payload SQLi...">
            <button type="submit" class="bg-red-700 hover:bg-red-600 text-white font-semibold py-2.5 px-6 rounded-xl text-sm transition">
                Buscar
            </button>
        </form>
    </div>

    @if(request('nombre'))
    <div class="bg-gray-900 rounded-xl px-4 py-3 mb-4">
        <p class="text-xs text-gray-500 mb-1 badge">Query vulnerable (simulado)</p>
        <p class="font-mono text-red-400 text-xs break-all">{{ $sql_vulnerable }}</p>
    </div>
    @endif

    <div class="glass rounded-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-800">
                    <th class="text-left text-gray-400 font-medium px-6 py-4">Nombre</th>
                    <th class="text-left text-gray-400 font-medium px-6 py-4">Categoria</th>
                    <th class="text-left text-gray-400 font-medium px-6 py-4">Precio</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $p)
                <tr class="border-b border-gray-800 hover:bg-white hover:bg-opacity-5 transition">
                    <td class="px-6 py-4 text-white font-medium">{{ $p->nombre }}</td>
                    <td class="px-6 py-4 text-gray-400">{{ $p->categoria }}</td>
                    <td class="px-6 py-4 text-green-400">${{ number_format($p->precio, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="3" class="px-6 py-8 text-center text-gray-600">Sin resultados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
