
<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // Mostrar lista de usuarios [cite: 76]
    public function index()
    {
        $usuarios = Usuario::all(); // [cite: 78]
        return view('usuarios.index', compact('usuarios')); // [cite: 79]
    }

    // Formulario para crear [cite: 81]
    public function create()
    {
        return view('usuarios.create'); // [cite: 83]
    }

    // Guardar en la BD [cite: 85]
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255', // [cite: 88]
            'email'  => 'required|email|unique:usuarios,email', // [cite: 89]
        ]);
        Usuario::create($request->all()); // [cite: 91]
        return redirect()->route('usuarios.index')
            ->with('success', '¡Usuario creado correctamente!'); // [cite: 93]
    }

    // Mostrar un usuario específico [cite: 95]
    public function show(Usuario $usuario)
    {
        return view('usuarios.show', compact('usuario')); // [cite: 97]
    }

    // Formulario para editar [cite: 99]
    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', compact('usuario')); // [cite: 101]
    }

    // Actualizar datos [cite: 103]
    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'nombre' => 'required|string|max:255', // [cite: 106]
            'email'  => 'required|email|unique:usuarios,email,' . $usuario->id, // [cite: 107]
        ]);
        $usuario->update($request->all()); // [cite: 109]
        return redirect()->route('usuarios.index')
            ->with('success', '¡Usuario actualizado correctamente!'); // [cite: 111]
    }

    // Eliminar usuario [cite: 113]
    public function destroy(Usuario $usuario)
    {
        $usuario->delete(); // [cite: 115]
        return redirect()->route('usuarios.index')
            ->with('success', '¡Usuario eliminado correctamente!'); // [cite: 117]
    }
}