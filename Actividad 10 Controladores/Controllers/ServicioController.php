<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de servicios";
        return view('/servicios/inicio');
     }
     public function create() {
        return view('/servicios/formulario');
}
}