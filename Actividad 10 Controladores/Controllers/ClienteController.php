<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de clientes";
        return view('/clientes/inicio');
     }

     public function create() {
        return view('/clientes/formulario');
}
}