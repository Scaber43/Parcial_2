<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login 2FA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); } .input-field { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s; } .input-field:focus { background: rgba(255,255,255,0.12); border-color: rgba(99,102,241,0.6); outline: none; }</style>
</head>
<body class="bg-gray-950 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-10">
            <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-2">Laravel</p>
            <h1 class="text-4xl font-bold text-white">Iniciar Sesion</h1>
            <p class="text-gray-400 mt-2 text-sm">Autenticacion con 2FA</p>
        </div>
        @if($errors->any())
            <div class="border border-red-800 bg-red-950 text-red-300 px-4 py-3 rounded-xl mb-6 text-sm">
                {{ $errors->first() }}
            </div>
        @endif
        <div class="glass rounded-2xl p-8">
            <form method="POST" action="/login">
                @csrf
                <div class="mb-5">
                    <label class="block text-gray-300 text-sm font-medium mb-2">Correo</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="input-field w-full rounded-xl px-4 py-3 text-white text-sm"
                        placeholder="correo@ejemplo.com" required>
                </div>
                <div class="mb-6">
                    <label class="block text-gray-300 text-sm font-medium mb-2">Contrasena</label>
                    <input type="password" name="password"
                        class="input-field w-full rounded-xl px-4 py-3 text-white text-sm"
                        placeholder="Tu contrasena" required>
                </div>
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl text-sm transition">
                    Entrar
                </button>
            </form>
        </div>
    </div>
</body>
</html>
