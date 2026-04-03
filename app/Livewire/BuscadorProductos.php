<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Producto;
use Illuminate\View\View;

class BuscadorProductos extends Component
{
    // Esta propiedad guarda lo que escribes en el input
    public string $busqueda = '';

    public function render(): View
    {
        // Busca productos cuyo nombre coincida con la búsqueda 
        $productos = Producto::when($this->busqueda, fn($q) =>
            $q->where('nombre', 'LIKE', '%' . $this->busqueda . '%')
        )->limit(10)->get();

        return view('livewire.buscador-productos', compact('productos'));
    }
}