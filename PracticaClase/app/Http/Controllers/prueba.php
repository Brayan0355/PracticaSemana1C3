<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class prueba extends Controller
{
    public function index(){
        /*
            Crear tres variebles, 
            Una que guarde su nombre, otra
            que guarde su fecha de nacimiento
            y una tercera que sea un arreglo con el nombre
            de sus comidas favoritas.
        */
        
        $nombre = "Brayan Carranza"; 
        $fechaNacimiento = "2005-01-31"; 
        $comidasFavoritas = ["Pupusas", "Pizza", "Tacos"]; 

        return view('pagina', compact('nombre'));
        

    }

     private $cereales = [
            ['id' => 1, 'nombre' => 'Choco Krispis', 'precio' => '2.50'],
            ['id' => 2, 'nombre' => 'Zucaritas', 'precio' => '2.20']
        ];

    public function catalogo(){
       
       $cereales = $this->cereales;
        // Crear otro arreglo asociativo con 5 elementos y 3 campos con el id incluido
       

        return view('cereales', compact('cereales'));

    }

    public function ver($id){
        $cereal = collect($this->cereales)->firstWhere('id', $id);

        return view('cereal', compact('cereal'));

    }
}



