<?php

use Illuminate\Support\Facades\Route;
 
use App\Http\Controllers\prueba;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/pagina', [prueba::class, 'index']);
Route::get('/cereales', [prueba::class, 'catalogo']);
Route::get('/cereal/{id}', [prueba::class, 'ver']);
Route::get('/bebidas', [prueba::class, 'catalogoBebidas']);