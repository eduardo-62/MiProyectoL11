@extends('layouts.app')

@section('title', 'Perfil del Desarrollador')

@section('content')
    <div class="p-4 mb-6 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200 shadow-sm" role="alert">
        <span class="font-medium text-lg">¡Plantilla Maestra Aplicada!</span> 
    </div>

    <div class="max-w-md mx-auto bg-white rounded-xl shadow-2xl overflow-hidden border-t-8 border-blue-500">
        <div class="p-8">
            <div class="uppercase tracking-wide text-sm text-blue-500 font-semibold">Datos del Alumno</div>
            <h2 class="block mt-1 text-3xl leading-tight font-bold text-black titulo-pacifico">{{$minombre}} {{$miapellido}}</h2>
            <p class="mt-4 text-gray-600">
                Estudiante de 6to Semestre en la carrera de Ingeniería Informática. 
                Desarrollando componentes modernos con Laravel 12 y Tailwind.
            </p>
            
            <div class="mt-6 flex flex-wrap gap-2">
                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold uppercase">MVC</span>
                <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-bold uppercase">Blade Layouts</span>
                <span class="px-3 py-1 bg-orange-100 text-orange-800 rounded-full text-xs font-bold uppercase">Debian</span>
            </div>
        </div>
    </div>
@endsection
