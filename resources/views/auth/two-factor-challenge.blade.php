<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificacion 2FA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); } .input-field { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); } .input-field:focus { border-color: rgba(99,102,241,0.6); outline: none; }</style>
</head>
<body class="bg-gray-950 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-2">Seguridad</p>
            <h1 class="text-3xl font-bold text-white">Verificacion 2FA</h1>
            <p class="text-gray-400 mt-2 text-sm">Ingresa el codigo de tu app de autenticacion</p>
        </div>

        @if($errors->any())
            <div class="border border-red-800 bg-red-950 text-red-300 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="glass rounded-2xl p-8 mb-4">
            <form method="POST" action="/two-factor-challenge">
                @csrf
                <div class="mb-6">
                    <label class="block text-gray-300 text-sm font-medium mb-2">Codigo de autenticacion</label>
                    <input type="text" name="code" inputmode="numeric" maxlength="6"
                        class="input-field w-full rounded-xl px-4 py-4 text-white text-center text-3xl font-mono tracking-widest"
                        placeholder="000000" autofocus>
                </div>
                <button class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl text-sm transition">
                    Verificar
                </button>
            </form>
        </div>

        <div class="glass rounded-2xl p-6">
            <p class="text-gray-400 text-sm mb-4">No tienes acceso a tu app? Usa un codigo de recuperacion.</p>
            <form method="POST" action="/two-factor-challenge">
                @csrf
                <input type="text" name="recovery_code"
                    class="input-field w-full rounded-xl px-4 py-3 text-white text-sm font-mono mb-4"
                    placeholder="xxxx-xxxx-xxxx-xxxx">
                <button class="w-full bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-xl text-sm transition">
                    Usar codigo de recuperacion
                </button>
            </form>
        </div>
    </div>
</body>
</html>
