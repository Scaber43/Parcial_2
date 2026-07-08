<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Codigo QR 2FA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; } .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); } .input-field { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); } .input-field:focus { border-color: rgba(99,102,241,0.6); outline: none; }</style>
</head>
<body class="bg-gray-950 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-2">2FA Setup</p>
            <h1 class="text-3xl font-bold text-white">Escanea el QR</h1>
            <p class="text-gray-400 mt-2 text-sm">Usa Google Authenticator o Authy</p>
        </div>

        <div class="glass rounded-2xl p-8 mb-6 text-center">
            <div class="bg-white rounded-xl p-4 inline-block mb-6">
                {!! $qrCode !!}
            </div>
            <div class="bg-gray-900 rounded-xl px-4 py-3 mb-2">
                <p class="text-xs text-gray-500 mb-1">Clave secreta manual</p>
                <p class="font-mono text-indigo-400 text-sm break-all">{{ $secretKey }}</p>
            </div>
            <p class="text-gray-500 text-xs">Si no puedes escanear el QR ingresa esta clave manualmente en tu app</p>
        </div>

        <div class="glass rounded-2xl p-6">
            <p class="text-gray-300 text-sm font-medium mb-4">Confirma con el codigo de tu app</p>
            <form method="POST" action="/2fa/confirm">
                @csrf
                @if($errors->any())
                    <div class="border border-red-800 bg-red-950 text-red-300 px-4 py-3 rounded-xl mb-4 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif
                <input type="text" name="code" inputmode="numeric" maxlength="6"
                    class="input-field w-full rounded-xl px-4 py-3 text-white text-center text-2xl font-mono tracking-widest mb-4"
                    placeholder="000000" autofocus required>
                <button class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-3 rounded-xl text-sm transition">
                    Confirmar y activar 2FA
                </button>
            </form>
        </div>
    </div>
</body>
</html>
