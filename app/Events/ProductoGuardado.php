<?php

namespace App\Events;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ProductoGuardado
{
    use Dispatchable, SerializesModels;

    /**
     * Crear una nueva instancia del evento.
     */
    public function __construct(
        public Producto $producto,
        public string $accion,   // Recibirá 'creado' o 'actualizado' [cite: 24]
        public ?User $usuario = null
    ) {}
}