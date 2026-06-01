<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de productos";
        return view('/productos/inicio');
     }

     public function create() {
        return view('/productos/formulario');
}       
}
