<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CitaController extends Controller

{
    public function listado() {
        
        //return "Este es el listado de citas";
        return view('/citas/inicio');
     }

     public function create() {
        return view('/citas/formulario');
}
}