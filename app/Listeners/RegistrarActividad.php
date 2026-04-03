<?php

namespace App\Listeners;

use App\Events\ProductoGuardado;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class RegistrarActividad
{
    /**
     * Manejar el evento.
     */
    public function handle(ProductoGuardado $event): void
    {
        // Forzamos la acción a minúsculas para que el CSS de la vista lo detecte siempre
        $accionNormalizada = strtolower($event->accion);

        // Insertamos el registro en la tabla activity_logs
        ActivityLog::create([
            'accion'      => $accionNormalizada, // Guardará "creado" o "actualizado"
            'modelo'      => 'Producto',
            'modelo_id'   => $event->producto->id,
            'descripcion' => 'El producto "' . $event->producto->nombre . '" fue ' . $accionNormalizada . ' con éxito.',
            'user_id'     => $event->usuario?->id ?? Auth::id(),
        ]);
    }
}