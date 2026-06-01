<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PedidoController;

Route::view('/','inicio');

//Route::view('/servicios','/servicios/inicio');
//Route::view('/productos','/productos/inicio');
//Route::view('/citas','/citas/inicio');
//Route::view('/clientes','/clientes/inicio');
//Route::view('/pedidos','/pedidos/inicio');
//Route::view('/administradores','/administradores/inicio');

// Servicios
Route::get('/servicios', [ServicioController::class, 'listado']);
Route::get('/servicios/formulario', [ServicioController::class, 'create']);
Route::post('/servicios', [ServicioController::class, 'store']);

// Productos
Route::get('/productos', [ProductoController::class, 'listado']);
Route::get('/productos/formulario', [ProductoController::class, 'create']);
Route::post('/productos', [ProductoController::class, 'store']);

// Citas
Route::get('/citas', [CitaController::class, 'listado']);
Route::get('/citas/formulario', [CitaController::class, 'create']);
Route::post('/citas', [CitaController::class, 'store']);

// Clientes
Route::get('/clientes', [ClienteController::class, 'listado']);
Route::get('/clientes/formulario', [ClienteController::class, 'create']);
Route::post('/clientes', [ClienteController::class, 'store']);

// Pedidos
Route::get('/pedidos', [PedidoController::class, 'listado']);
Route::get('/pedidos/formulario', [PedidoController::class, 'create']);
Route::post('/pedidos', [PedidoController::class, 'store']);

// Administradores
Route::get('/administradores', [AdministradorController::class, 'listado']);
Route::get('/administradores/formulario', [AdministradorController::class, 'create']);
Route::post('/administradores', [AdministradorController::class, 'store']);


