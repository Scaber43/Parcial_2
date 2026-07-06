<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Demo XSS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .badge { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
    </style>
</head>
<body class="bg-gray-950 min-h-screen">
    <div class="flex min-h-screen">
        <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6 flex flex-col">
            <div class="mb-10">
                <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-1">Laravel</p>
                <h2 class="text-white text-xl font-bold">Security Lab</h2>
            </div>
            <nav class="flex flex-col gap-1">
                <a href="/" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 text-sm font-medium transition">
                    <div class="w-1.5 h-1.5 rounded-full bg-indigo-400"></div>
                    Formulario CSRF
                </a>
                <a href="/xss-demo?input=&lt;script&gt;alert('XSS')&lt;/script&gt;" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-red-900 text-white text-sm font-medium">
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                    Demo XSS
                </a>
                <a href="/sin-csrf" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 text-sm font-medium transition">
                    <div class="w-1.5 h-1.5 rounded-full bg-yellow-400"></div>
                    Error 419
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-10">
            <div class="max-w-2xl">
                <div class="mb-10">
                    <span class="badge text-red-400 bg-red-950 border border-red-800 px-2 py-1 rounded">XSS Attack</span>
                    <h1 class="text-3xl font-bold text-white mt-3">Cross-Site Scripting</h1>
                    <p class="text-gray-400 mt-1">Demostracion de proteccion contra inyeccion de scripts maliciosos.</p>
                </div>

                <div class="glass rounded-2xl p-8 mb-6 border-green-900">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-white font-semibold text-sm">Con proteccion Blade</h2>
                        <span class="badge text-green-400 bg-green-950 border border-green-800 px-2 py-1 rounded">Seguro</span>
                    </div>
                    <p class="text-gray-500 text-xs mb-3">El script se escapa y se muestra como texto plano:</p>
                    <div class="bg-gray-900 border border-gray-700 p-4 rounded-xl font-mono text-sm text-green-400 break-all">{{ $input }}</div>
                </div>

                <div class="glass rounded-2xl p-8 mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-white font-semibold text-sm">Sin proteccion</h2>
                        <span class="badge text-red-400 bg-red-950 border border-red-800 px-2 py-1 rounded">Peligroso</span>
                    </div>
                    <p class="text-gray-500 text-xs mb-3">Usar siempre dobles llaves para evitar XSS almacenado:</p>
                    <div class="bg-gray-900 border border-red-900 p-4 rounded-xl font-mono text-sm text-red-400 break-all">{{ $input }}</div>
                </div>

                <a href="/" class="inline-block bg-gray-800 hover:bg-gray-700 text-white font-medium py-3 px-6 rounded-xl text-sm transition">
                    Volver
                </a>
            </div>
        </main>
    </div>
</body>
</html>
