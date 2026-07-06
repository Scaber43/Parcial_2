<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sin CSRF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .input-field { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); }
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
                <a href="/xss-demo?input=&lt;script&gt;alert('XSS')&lt;/script&gt;" class="flex items-center gap-3 px-3 py-2 rounded-lg text-gray-400 hover:text-white hover:bg-gray-800 text-sm font-medium transition">
                    <div class="w-1.5 h-1.5 rounded-full bg-red-400"></div>
                    Demo XSS
                </a>
                <a href="/sin-csrf" class="flex items-center gap-3 px-3 py-2 rounded-lg bg-yellow-900 text-white text-sm font-medium">
                    <div class="w-1.5 h-1.5 rounded-full bg-white"></div>
                    Error 419
                </a>
            </nav>
        </aside>

        <main class="flex-1 p-10">
            <div class="max-w-2xl">
                <div class="mb-10">
                    <span class="badge text-yellow-400 bg-yellow-950 border border-yellow-800 px-2 py-1 rounded">CSRF Missing</span>
                    <h1 class="text-3xl font-bold text-white mt-3">Formulario sin Token</h1>
                    <p class="text-gray-400 mt-1">Este formulario generara un error 419 al enviarse.</p>
                </div>

                <div class="border border-yellow-900 bg-yellow-950 bg-opacity-30 rounded-xl px-5 py-4 mb-8">
                    <p class="text-yellow-300 text-sm">Laravel rechaza cualquier peticion POST sin un token CSRF valido. El error <strong>419 Page Expired</strong> confirma que la proteccion esta activa.</p>
                </div>

                <div class="glass rounded-2xl p-8">
                    <form method="POST" action="/comentarios">
                        <div class="mb-5">
                            <label class="block text-gray-300 text-sm font-medium mb-2">Autor</label>
                            <input type="text" name="autor"
                                class="input-field w-full rounded-xl px-4 py-3 text-white text-sm"
                                value="Atacante">
                        </div>
                        <div class="mb-6">
                            <label class="block text-gray-300 text-sm font-medium mb-2">Contenido</label>
                            <textarea name="contenido" rows="3"
                                class="input-field w-full rounded-xl px-4 py-3 text-white text-sm resize-none">Intento de ataque CSRF</textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-yellow-600 hover:bg-yellow-500 text-white font-semibold py-3 rounded-xl text-sm transition duration-200">
                            Enviar sin Token CSRF
                        </button>
                    </form>
                </div>

                <a href="/" class="inline-block mt-6 bg-gray-800 hover:bg-gray-700 text-white font-medium py-3 px-6 rounded-xl text-sm transition">
                    Volver
                </a>
            </div>
        </main>
    </div>
</body>
</html>
