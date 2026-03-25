<?php

use Illuminate\Support\Facades\Route;
// Importamos el controlador de la práctica [cite: 205]
use App\Http\Controllers\UsuarioController;

Route::get('/', function () {
    return view('welcome');
});

// Esta línea registra las 7 rutas del CRUD automáticamente [cite: 206, 207]
Route::resource('usuarios', UsuarioController::class);