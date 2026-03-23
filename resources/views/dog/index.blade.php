<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Componentes Tailwind - MiProyectoL11</title>
</head>
<body class="bg-gray-100 h-screen flex flex-col items-center justify-center p-6">

    <div class="max-w-md w-full p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400 shadow-md" role="alert">
        <span class="font-medium">¡Práctica de Componentes Exitosa!</span> Tailwind CSS está funcionando en el servidor Debian.
    </div>

    <div class="max-w-sm rounded overflow-hidden shadow-lg bg-white p-6 border-t-4 border-blue-500">
        <div class="px-6 py-4">
            <div class="font-bold text-xl mb-2 text-gray-800">Perfil del Desarrollador</div>
            <p class="text-gray-700 text-base">
                <strong>Nombre:</strong> <span class="text-blue-600">{{$minombre}}</span>
            </p>
            <p class="text-gray-700 text-base mt-2">
                <strong>Apellido:</strong> <span class="text-blue-600">{{$miapellido}}</span>
            </p>
        </div>
        <div class="px-6 pt-4 pb-2">
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">#Laravel11</span>
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">#TailwindCSS</span>
            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">#Debian13</span>
        </div>
    </div>

</body>
</html>
