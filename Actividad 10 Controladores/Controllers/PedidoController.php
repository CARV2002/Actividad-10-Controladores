<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function listado() {
        
        //return "Este es el listado de pedidos";
        return view('/pedidos/inicio');
     }

     public function create() {
        return view('/pedidos/formulario');
}
}
