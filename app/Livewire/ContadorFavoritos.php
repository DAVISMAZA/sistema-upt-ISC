<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Producto;

class ContadorFavoritos extends Component
{
    public $total = 0;

    public function mount()
    {
        $this->actualizarConteo();
    }

    public function actualizarConteo()
    {
        if (Auth::check()) {
            $this->total = Auth::user()->favoritos()->count();
        }
    }

    public function toggleFavorito($productoId)
    {
        if (Auth::check()) {
            // El método toggle agrega si no existe o quita si ya existe
            Auth::user()->favoritos()->toggle($productoId);
            $this->actualizarConteo();
        }
    }

    public function render()
    {
        return view('livewire.contador-favoritos');
    }
}