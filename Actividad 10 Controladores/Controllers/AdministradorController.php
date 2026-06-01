<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdministradorController extends Controller
{
    //
    public function listado() {
        
        //return "Este es el listado de administradores";
        return view('/administradores/inicio');
    }

    public function create() {
        return view('/administradores/formulario');
    }

}
