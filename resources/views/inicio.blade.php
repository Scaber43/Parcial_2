<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-lg w-full">
        <h1 class="text-3xl font-bold text-indigo-600 mb-2">Página de Inicio</h1>
        <p class="text-gray-500 mb-6">Middleware <span class="font-semibold text-indigo-400">SoloCelular</span> activo en esta ruta.</p>
        <p class="text-sm text-gray-400 mb-8">Si estás en PC ves esto. En celular te redirige a <code class="bg-gray-100 px-1 rounded">/movil</code>.</p>
        <div class="flex gap-4">
            <a href="/ruta2" class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600">Ruta 2</a>
            <a href="/ruta3" class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600">Ruta 3</a>
            <a href="/admin/panel" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Admin</a>
        </div>
    </div>
</body>
</html>
