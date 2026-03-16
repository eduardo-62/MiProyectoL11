<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8" />
    <title>Prueba de Controlador - MiProyectoL11</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 50px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #ff2d20; }
    </style>
  </head>
  <body>
    <div class="card">
        <h1>¡Hola desde la Vista!</h1>
        <p><strong>Nombre:</strong> {{$minombre}}</p>
        <p><strong>Apellido:</strong> {{$miapellido}}</p>
        <hr>
        <p>Esta información viene directamente desde el <strong>DogController</strong>.</p>
    </div>
  </body>
</html>
