<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // LISTADO DE USUARIOS
    public function index()
    {
        $usuarios = Usuario::all();
        return view('usuarios.index', compact('usuarios'));
    }

    // MOSTRAR FORMULARIO
    public function create()
    {
        return view('usuarios.create');
    }

    // GUARDAR EN BD
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:usuarios',
        ]);

        Usuario::create($request->all());

        return redirect()->route('usuarios.index');
    }
}