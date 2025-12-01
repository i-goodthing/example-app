<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Animales;

class MainController extends Controller
{
    public function animales(){
        return view('animales');
    }

    public function details(){
        return "Aqui veras el detalle de los productos";
    }

    public function mostrarLayout($pagina = 'inicio') {
    $ruta = '';

    switch($pagina) {
        case 'inicio':
            $ruta = 'inicio';
            break;
        //Mostrar formulario
        case 'crear':
            $ruta = 'register-animales';
            break;
        default:
            $ruta = 'inicio';
    }

        return view('animales', ['pagina' => $ruta]);
    }

    //Recoger los datos del formulario
    public function store(Request $request){
        //validar datos
        $validated = $request->validate([
        'nombre' => 'required|string|max:50',
        'edad'   => 'required|integer|min:0|max:30',
        'peso'   => 'required|numeric|min:0|max:200',
        'tipo'   => 'required|in:perro,gato,conejo,pajaro',
    ]);

    // echo "Nombre: " . $validated['nombre'] . "<br>";
    // echo "Edad: " . $validated['edad'] . "<br>";
    // echo "Peso: " . $validated['peso'] . "<br>";
    // echo "Tipo: " . $validated['tipo'] . "<br>";

    $nuevoAnimal = new animales($validated['nombre'], $validated['edad'], $validated['peso'], $validated['tipo']);
    $rutaArchivo = storage_path('animales.json');
    
    if(!file_exists($rutaArchivo)){
        $animalesArray = [];
    } else {
        $contenidoTexto = file_get_contents($rutaArchivo);
        $animalesArray = json_decode($contenidoTexto, true);
    }

    $animales[] = [
            'nombre' => $validated['nombre'],
            'edad'   => $validated['edad'],
            'peso'   => $validated['peso'],
            'tipo'   => $validated['tipo'],
    ];

    file_put_contents($rutaArchivo, json_encode($animales, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
}
