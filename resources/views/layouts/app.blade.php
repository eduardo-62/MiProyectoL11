<!doctype html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Mi App Laravel')</title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  
  <style>
    .titulo-pacifico { font-family: 'Pacifico', cursive; }
  </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  <header class="bg-blue-600 text-white p-4 shadow-lg">
    <div class="container mx-auto flex justify-between items-center">
      <h1 class="text-2xl titulo-pacifico">IT Tizimín</h1>
      <nav>
        <ul class="flex space-x-4">
          <li><a href="/" class="hover:underline">Inicio</a></li>
          <li><a href="/saludos/Eduardo" class="hover:underline">Saludos</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="flex-grow container mx-auto p-6">
       @yield('content')
  </main>

  <footer class="bg-gray-800 text-white text-center p-4 mt-auto">
    <p>&copy; 2026 - Eduardo Cocom | Ingeniería Informática</p>
  </footer> 

</body>
</html>
