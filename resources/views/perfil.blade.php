<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil 2FA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); } .badge { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }</style>
</head>
<body class="bg-gray-950 min-h-screen p-8">
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-10">
            <div>
                <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-1">Laravel</p>
                <h1 class="text-3xl font-bold text-white">Mi Perfil</h1>
            </div>
            <form method="POST" action="/logout">
                @csrf
                <button class="text-gray-400 hover:text-white text-sm transition">Cerrar sesion</button>
            </form>
        </div>

        @if(session('status'))
            <div class="border border-green-800 bg-green-950 text-green-300 px-5 py-4 rounded-xl mb-6 text-sm">
                {{ session('status') }}
            </div>
        @endif
        @if(session('error'))
            <div class="border border-red-800 bg-red-950 text-red-300 px-5 py-4 rounded-xl mb-6 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <!-- Info usuario -->
        <div class="glass rounded-2xl p-6 mb-6">
            <p class="text-xs text-gray-500 badge mb-4">Informacion</p>
            <div class="flex flex-col gap-2">
                <div class="flex justify-between">
                    <span class="text-gray-400 text-sm">Nombre</span>
                    <span class="text-white text-sm font-medium">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400 text-sm">Correo</span>
                    <span class="text-white text-sm font-medium">{{ $user->email }}</span>
                </div>
            </div>
        </div>

        <!-- Estado 2FA -->
        <div class="glass rounded-2xl p-6 mb-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <p class="text-xs text-gray-500 badge mb-1">Seguridad</p>
                    <h2 class="text-white font-semibold">Autenticacion de Dos Factores</h2>
                </div>
                @if($user->two_factor_confirmed_at)
                    <span class="badge text-green-400 bg-green-950 border border-green-800 px-2 py-1 rounded">Activo</span>
                @elseif($user->two_factor_secret)
                    <span class="badge text-yellow-400 bg-yellow-950 border border-yellow-800 px-2 py-1 rounded">Pendiente confirmacion</span>
                @else
                    <span class="badge text-red-400 bg-red-950 border border-red-800 px-2 py-1 rounded">Inactivo</span>
                @endif
            </div>

            @if(!$user->two_factor_secret)
                <p class="text-gray-400 text-sm mb-4">Activa el 2FA para proteger tu cuenta con Google Authenticator o Authy.</p>
                <form method="POST" action="/2fa/enable">
                    @csrf
                    <button class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl text-sm transition">
                        Activar 2FA
                    </button>
                </form>

            @elseif(!$user->two_factor_confirmed_at)
                <p class="text-gray-400 text-sm mb-4">Escanea el codigo QR con tu app y confirma con el codigo generado.</p>
                <div class="flex gap-3">
                    <a href="/2fa/qr" class="flex-1 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl text-sm text-center transition">
                        Ver codigo QR
                    </a>
                    <form method="POST" action="/2fa/disable" class="flex-1">
                        @csrf
                        <button class="w-full bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-xl text-sm transition">
                            Cancelar
                        </button>
                    </form>
                </div>

            @else
                <p class="text-gray-400 text-sm mb-4">Tu cuenta esta protegida con autenticacion de dos factores.</p>
                <div class="flex gap-3">
                    <a href="/2fa/recovery" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-xl text-sm text-center transition">
                        Ver codigos de recuperacion
                    </a>
                    <form method="POST" action="/2fa/disable" class="flex-1">
                        @csrf
                        <button class="w-full bg-red-700 hover:bg-red-600 text-white font-semibold py-3 rounded-xl text-sm transition">
                            Desactivar 2FA
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
