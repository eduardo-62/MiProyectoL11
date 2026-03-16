<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DogController extends Controller
{
    public function index() {
        $nombre = "Eduardo";
        $apellido = "eduardo"; // Identidad de sistema
        
        return view('dog.index')
            ->with('minombre', $nombre)
            ->with('miapellido', $apellido);
    }
}
