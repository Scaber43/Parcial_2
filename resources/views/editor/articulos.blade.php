<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editor Artículos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-50 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-lg w-full">
        <div class="text-5xl mb-4">✏️</div>
        <h1 class="text-3xl font-bold text-blue-600 mb-2">Artículos del Editor</h1>
        <p class="text-gray-500">Solo usuarios con rol <span class="font-semibold text-blue-400">"editor"</span> pueden ver esto.</p>
        <p class="text-sm text-gray-400 mt-2">Middleware <span class="font-semibold">VerificarRol</span> protege esta ruta.</p>
    </div>
</body>
</html>
