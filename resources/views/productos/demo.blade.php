@extends('layout')
@section('content')
<div class="max-w-3xl">
    <div class="mb-10">
        <span class="badge text-indigo-400 bg-indigo-950 border border-indigo-800 px-2 py-1 rounded">SQL Injection</span>
        <h1 class="text-3xl font-bold text-white mt-3">Analisis de Codigo</h1>
        <p class="text-gray-400 mt-1">Identifica que fragmentos son seguros y cuales son vulnerables.</p>
    </div>

    <div class="flex flex-col gap-4">
        @foreach($ejemplos as $e)
        <div class="glass rounded-2xl p-6 {{ $e['tipo'] === 'SEGURO' ? 'border-green-900' : 'border-red-900' }} border">
            <div class="flex items-center justify-between mb-4">
                <span class="badge px-2 py-1 rounded {{ $e['tipo'] === 'SEGURO' ? 'text-green-400 bg-green-950 border border-green-800' : 'text-red-400 bg-red-950 border border-red-800' }}">
                    {{ $e['tipo'] }}
                </span>
            </div>
            <div class="bg-gray-900 rounded-xl px-4 py-3 font-mono text-sm {{ $e['tipo'] === 'SEGURO' ? 'text-green-300' : 'text-red-300' }} mb-4 break-all">
                {{ $e['codigo'] }}
            </div>
            <p class="text-gray-400 text-sm">{{ $e['razon'] }}</p>
        </div>
        @endforeach
    </div>
</div>
@endsection
