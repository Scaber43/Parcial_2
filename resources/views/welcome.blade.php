<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Rate Limiting Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.1); }
        .input-field { background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15); transition: all 0.2s; }
        .input-field:focus { background: rgba(255,255,255,0.12); border-color: rgba(99,102,241,0.6); outline: none; }
        .badge { font-size: 0.65rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; }
        .log-entry { animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-gray-950 min-h-screen">
<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 border-r border-gray-800 p-6 flex flex-col">
        <div class="mb-10">
            <p class="text-xs text-gray-500 font-semibold tracking-widest uppercase mb-1">Laravel</p>
            <h2 class="text-white text-xl font-bold">Rate Limit Lab</h2>
        </div>
        <nav class="flex flex-col gap-2">
            <div class="px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium">Demo Interactivo</div>
            <div class="px-3 py-2 rounded-lg text-gray-400 text-sm">
                <p class="text-xs text-gray-600 mb-1 badge">Limites configurados</p>
                <div class="flex flex-col gap-1 mt-2">
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-xs">POST /login</span>
                        <span class="text-indigo-400 text-xs font-mono">5/min</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-xs">GET /api/productos</span>
                        <span class="text-indigo-400 text-xs font-mono">10/min</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-400 text-xs">POST /password/reset</span>
                        <span class="text-indigo-400 text-xs font-mono">3/hora</span>
                    </div>
                </div>
            </div>
        </nav>
        <div class="mt-auto">
            <div class="glass rounded-xl p-4">
                <p class="text-xs text-gray-400 badge mb-2">Proteccion</p>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></div>
                    <span class="text-green-400 text-sm font-medium">Rate Limiting activo</span>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-10 overflow-y-auto">
        <div class="max-w-3xl">
            <div class="mb-10">
                <span class="badge text-indigo-400 bg-indigo-950 border border-indigo-800 px-2 py-1 rounded">Fuerza Bruta</span>
                <h1 class="text-3xl font-bold text-white mt-3">Rate Limiting Demo</h1>
                <p class="text-gray-400 mt-1">Prueba los limites de intentos en tiempo real.</p>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">

                <!-- Demo Login -->
                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-white font-semibold text-sm">POST /api/login</h2>
                        <span class="badge text-yellow-400 bg-yellow-950 border border-yellow-800 px-2 py-1 rounded">5/min</span>
                    </div>
                    <p class="text-gray-500 text-xs mb-4">Haz clic varias veces para disparar el rate limit</p>
                    <button onclick="testLogin()"
                        class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold py-2.5 rounded-xl text-sm transition mb-3">
                        Intentar login fallido
                    </button>
                    <div id="login-counter" class="text-center">
                        <span class="text-gray-600 text-xs">Intentos: <span id="login-count" class="text-white font-mono">0</span></span>
                    </div>
                </div>

                <!-- Demo API -->
                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-white font-semibold text-sm">GET /api/productos</h2>
                        <span class="badge text-blue-400 bg-blue-950 border border-blue-800 px-2 py-1 rounded">10/min</span>
                    </div>
                    <p class="text-gray-500 text-xs mb-4">Sin token - limite anonimo de 10 por minuto</p>
                    <button onclick="testApi()"
                        class="w-full bg-blue-600 hover:bg-blue-500 text-white font-semibold py-2.5 rounded-xl text-sm transition mb-3">
                        Consultar API
                    </button>
                    <div class="text-center">
                        <span class="text-gray-600 text-xs">Peticiones: <span id="api-count" class="text-white font-mono">0</span></span>
                    </div>
                </div>

                <!-- Demo Reset Password -->
                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-white font-semibold text-sm">POST /password/reset</h2>
                        <span class="badge text-red-400 bg-red-950 border border-red-800 px-2 py-1 rounded">3/hora</span>
                    </div>
                    <p class="text-gray-500 text-xs mb-4">Limite estricto - solo 3 intentos por hora</p>
                    <button onclick="testReset()"
                        class="w-full bg-red-700 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl text-sm transition mb-3">
                        Reset password
                    </button>
                    <div class="text-center">
                        <span class="text-gray-600 text-xs">Intentos: <span id="reset-count" class="text-white font-mono">0</span></span>
                    </div>
                </div>

                <!-- Status -->
                <div class="glass rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-white font-semibold text-sm">Estado Rate Limit</h2>
                        <span class="badge text-green-400 bg-green-950 border border-green-800 px-2 py-1 rounded">Live</span>
                    </div>
                    <p class="text-gray-500 text-xs mb-4">Consulta el estado actual de bloqueo</p>
                    <button onclick="checkStatus()"
                        class="w-full bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2.5 rounded-xl text-sm transition mb-3">
                        Ver estado
                    </button>
                    <div id="status-result" class="text-xs text-gray-500 font-mono"></div>
                </div>

            </div>

            <!-- Log de respuestas -->
            <div class="glass rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-white font-semibold text-sm">Respuestas del servidor</h2>
                    <button onclick="clearLog()" class="text-gray-600 hover:text-gray-400 text-xs transition">Limpiar</button>
                </div>
                <div id="log" class="flex flex-col gap-2 max-h-64 overflow-y-auto">
                    <p class="text-gray-600 text-xs text-center py-4">Haz clic en los botones para ver las respuestas...</p>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
let loginCount = 0, apiCount = 0, resetCount = 0;

function addLog(status, endpoint, data) {
    const log  = document.getElementById('log');
    const color = status === 429 ? 'text-red-400 border-red-900' : status === 200 || status === 201 ? 'text-green-400 border-green-900' : 'text-yellow-400 border-yellow-900';
    const entry = document.createElement('div');
    entry.className = `log-entry bg-gray-900 border ${color} rounded-xl px-4 py-3`;
    entry.innerHTML = `
        <div class="flex items-center justify-between mb-1">
            <span class="font-mono text-xs">${endpoint}</span>
            <span class="badge px-2 py-0.5 rounded ${status === 429 ? 'bg-red-950 text-red-400' : 'bg-green-950 text-green-400'}">${status}</span>
        </div>
        <pre class="text-xs opacity-70 whitespace-pre-wrap">${JSON.stringify(data, null, 2)}</pre>
    `;
    log.insertBefore(entry, log.firstChild);
    if (log.children.length > 10) log.removeChild(log.lastChild);
}

async function testLogin() {
    loginCount++;
    document.getElementById('login-count').textContent = loginCount;
    const res = await fetch('/api/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ email: 'hacker@test.com', password: 'wrong' })
    });
    addLog(res.status, 'POST /api/login', await res.json());
}

async function testApi() {
    apiCount++;
    document.getElementById('api-count').textContent = apiCount;
    const res = await fetch('/api/productos', { headers: { 'Accept': 'application/json' } });
    const data = res.status === 429 ? await res.json() : { status: res.status, message: 'Respuesta recibida' };
    addLog(res.status, 'GET /api/productos', data);
}

async function testReset() {
    resetCount++;
    document.getElementById('reset-count').textContent = resetCount;
    const res = await fetch('/api/password/reset', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ email: 'test@test.com' })
    });
    addLog(res.status, 'POST /api/password/reset', await res.json());
}

async function checkStatus() {
    const res  = await fetch('/api/rate-limit-status?email=hacker@test.com', { headers: { 'Accept': 'application/json' } });
    const data = await res.json();
    document.getElementById('status-result').textContent = JSON.stringify(data, null, 2);
}

function clearLog() {
    document.getElementById('log').innerHTML = '<p class="text-gray-600 text-xs text-center py-4">Log limpiado...</p>';
}
</script>
</body>
</html>
