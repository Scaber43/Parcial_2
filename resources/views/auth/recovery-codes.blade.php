<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Codigos de Recuperacion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }</style>
</head>
<body class="bg-gray-950 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-2">2FA</p>
            <h1 class="text-3xl font-bold text-white">Codigos de Recuperacion</h1>
            <p class="text-gray-400 mt-2 text-sm">Guardalos en un lugar seguro</p>
        </div>

        <div class="border border-yellow-800 bg-yellow-950 bg-opacity-30 rounded-xl px-5 py-4 mb-6">
            <p class="text-yellow-300 text-sm">Cada codigo solo puede usarse una vez. Si los usas todos, genera nuevos desde tu perfil.</p>
        </div>

        <div class="glass rounded-2xl p-6 mb-6">
            <div class="grid grid-cols-2 gap-3">
                @foreach($codes as $code)
                    <div class="bg-gray-900 rounded-xl px-4 py-3 font-mono text-sm text-indigo-400 text-center">
                        {{ $code }}
                    </div>
                @endforeach
            </div>
        </div>

        <a href="/perfil" class="block w-full bg-gray-800 hover:bg-gray-700 text-white font-medium py-3 rounded-xl text-sm text-center transition">
            Volver al perfil
        </a>
    </div>
</body>
</html>
