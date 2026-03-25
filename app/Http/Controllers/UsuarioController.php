<?php

namespace App\Http\Controllers; // 

use App\Models\Usuario; // [cite: 72]
use Illuminate\Http\Request; // [cite: 73]

class UsuarioController extends Controller // [cite: 74]
{
    public function index() // [cite: 76]
    {
        $usuarios = Usuario::all(); // [cite: 78]
        return view('usuarios.index', compact('usuarios')); // [cite: 79]
    }
    
    // ... el resto de tus funciones (store, edit, etc.) [cite: 81-118]
}