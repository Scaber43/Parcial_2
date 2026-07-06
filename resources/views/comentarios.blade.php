<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Security Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .input-field { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s; }
        .input-field:focus { background: rgba(255,255,255,0.12); border-color: rgba(99,102,241,0.6); outline: none; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .badge { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
    </style>
</head>
<body class="bg-gray-950 min-h-screen">

    <!-- Sidebar -->
    <div class="flex min-h-screen">
        <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6 flex flex-col">
            <div class="mb-10">
                <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-1">Laravel</p>
                <h2 class="text-white text-xl font-bold">Security Lab</h2>
            </div>
            <nav class="flex flex-col gap-1">
                <a href="/" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium">
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                    Formulario CSRF
                </a>
                <a href="/xss-demo?input=&lt;script&gt;alert('XSS')&lt;/script&gt;" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 text-sm font-medium transition">
                    <div class="w-1.5 h-1.5 rounded-full bg-red-400"></div>
                    Demo XSS
                </a>
                <a href="/sin-csrf" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 text-sm font-medium transition">
                    <div class="w-1.5 h-1.5 rounded-full bg-yellow-400"></div>
                    Error 419
                </a>
            </nav>
            <div class="mt-auto">
                <div class="glass rounded-xl p-4">
                    <p class="text-xs text-gray-400 mb-1 badge">Estado</p>
                    <div class="flex items-center gap-2 mt-2">
                        <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                        <span class="text-green-400 text-sm font-medium">Protegido</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-10">
            <div class="max-w-2xl">

                <!-- Header -->
                <div class="mb-10">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="badge text-indigo-400 bg-indigo-950 border border-indigo-800 px-2 py-1 rounded">CSRF Protection</span>
                        <span class="badge text-green-400 bg-green-950 border border-green-800 px-2 py-1 rounded">Active</span>
                    </div>
                    <h1 class="text-3xl font-bold text-white mt-3">Formulario Seguro</h1>
                    <p class="text-gray-400 mt-1">Proteccion contra Cross-Site Request Forgery habilitada.</p>
                </div>

                @if(session('success'))
                <div class="border border-green-800 bg-green-950 text-green-300 px-5 py-4 rounded-xl mb-6 text-sm">
                    {{ session('success') }}
                </div>
                @endif

                <!-- Form card -->
                <div class="glass rounded-2xl p-8 mb-8">
                    <form method="POST" action="/comentarios">
                        @csrf
                        <div class="mb-5">
                            <label class="block text-gray-300 text-sm font-medium mb-2">Autor</label>
                            <input type="text" name="autor"
                                class="input-field w-full rounded-xl px-4 py-3 text-white placeholder-gray-600 text-sm"
                                placeholder="Nombre" required>
                        </div>
                        <div class="mb-6">
                            <label class="block text-gray-300 text-sm font-medium mb-2">Comentario</label>
                            <textarea name="contenido" rows="4"
                                class="input-field w-full rounded-xl px-4 py-3 text-white placeholder-gray-600 text-sm resize-none"
                                placeholder="Escribe tu comentario..." required></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl text-sm transition duration-200">
                            Enviar
                        </button>
                    </form>
                </div>

                <!-- Comentarios -->
                <div class="glass rounded-2xl p-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-white font-semibold">Comentarios</h2>
                        <span class="badge text-gray-400 bg-gray-800 px-2 py-1 rounded">Escape Blade activo</span>
                    </div>
                    @forelse($comentarios as $c)
                        <div class="border-b border-gray-800 py-4 last:border-0">
                            <p class="text-indigo-400 text-sm font-semibold">{{ $c->autor }}</p>
                            <p class="text-gray-300 text-sm mt-1">{{ $c->contenido }}</p>
                            <p class="text-gray-600 text-xs mt-2">{{ $c->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-gray-600 text-sm text-center py-6">Sin comentarios aun.</p>
                    @endforelse
                </div>

            </div>
        </main>
    </div>

</body>
</html>
