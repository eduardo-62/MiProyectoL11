<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DogController; // Importante para que Laravel encuentre el archivo

// Cambiamos la ruta raíz para que use el controlador
Route::get('/', [DogController::class, 'index']);

// La ruta de saludos que agregaste antes
Route::get('/saludos/{nombre}/{carrera?}', function ($nombre, $carrera = null) {
    if($carrera) {
        return "Saludos {$nombre}, bienvenid@ a la carrera de {$carrera}";
    }
    return "Saludos {$nombre}, bienvenid@";
});
