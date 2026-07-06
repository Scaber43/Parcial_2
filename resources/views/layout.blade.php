<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>SQL Injection Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .input-field { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s; }
        .input-field:focus { background: rgba(255,255,255,0.12); border-color: rgba(99,102,241,0.6); outline: none; }
        .badge { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
        .code { font-family: 'Courier New', monospace; }
    </style>
</head>
<body class="bg-gray-950 min-h-screen">
<div class="flex min-h-screen">
    <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6 flex flex-col">
        <div class="mb-10">
            <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-1">Laravel</p>
            <h2 class="text-white text-xl font-bold">SQL Injection Lab</h2>
        </div>
        <nav class="flex flex-col gap-1">
            <a href="/demo" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->is('demo') ? 'bg-indigo-600 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} text-sm font-medium transition">
                <div class="w-1.5 h-1.5 rounded-full {{ request()->is('demo') ? 'bg-white' : 'bg-indigo-400' }}"></div>
                Analisis de Codigo
            </a>
            <a href="/seguro" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->is('seguro') ? 'bg-green-800 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} text-sm font-medium transition">
                <div class="w-1.5 h-1.5 rounded-full {{ request()->is('seguro') ? 'bg-white' : 'bg-green-400' }}"></div>
                Busqueda Segura
            </a>
            <a href="/vulnerable" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->is('vulnerable') ? 'bg-red-900 text-white' : 'text-gray-400 hover:text-white hover:bg-gray-800' }} text-sm font-medium transition">
                <div class="w-1.5 h-1.5 rounded-full {{ request()->is('vulnerable') ? 'bg-white' : 'bg-red-400' }}"></div>
                Demo Vulnerable
            </a>
        </nav>
        <div class="mt-auto">
            <div class="glass rounded-xl p-4">
                <p class="text-xs text-gray-400 mb-2 badge">Proteccion</p>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-green-400 text-sm font-medium">Eloquent ORM activo</span>
                </div>
            </div>
        </div>
    </aside>
    <main class="flex-1 p-10 overflow-y-auto">
        @yield('content')
    </main>
</div>
</body>
</html>
