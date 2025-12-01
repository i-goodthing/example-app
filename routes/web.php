<?php

use Illuminate\Support\Facades\Route;
//Para indicar que vamos usar a esa clase usando su namespace y el nombre de la clase asi especificamos que vamos a usar ese controller
use App\Http\Controllers\MainController;
use App\Http\Controllers\AuthController;

//Aqui le pasamos la clase y el nombre del la function de esa clase
Route::get('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/animales/{pagina?}', [MainController::class, 'mostrarLayout'])->name('form.create');
Route::post('/animales/store', [MainController::class, 'store'])->name('animales.store');
Route::get('/', [MainController::class, 'guardarAnimales']);
Route::resource('post', MainController::class);


//ESTO DE AQUI SON PRUEBAS DADO QUE PARA ESTO DEBERÍA HACERSE CON CONTROLLADORES
// Route::get('/', function () {
//     return "welcome to the";
// });

// //Con esto podemos accerder a un producto en concreto al que le pasemos un id como por ejemplo una vista detalle producto
// Route::get('/products/{id}', function($id){
//     return "Aqui se mostraran un producto gracias a su id {$id}";
// });

// //igual que e l anterior, pero la category es opcional y si no se lo pasamos el valor por defecto es null
// Route::get('/products/{id}/{category?}', function($id, $category = null){
//     //Valor por defecto
//     $message = "Aqui se mostraran un producto gracias a su id {$id}";
//     //Si la categoría existe es decir le pasamos parametro en la url mostramos el mensaje si no se retorna el de por defecto
//     if($category){
//         $message = "Aqui se mostraran un producto gracias a su id {$id} y categoría {$category}";
//     }
//     return $message;
// });

// //Peticion post esto por ejemplo en un formulario pondríamos action="/products"
// Route::post('/products', function(){
//     return "Aqui se mostraran todos los productos";
// });
