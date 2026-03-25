<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    use HasFactory;

    // Nombre de la tabla (opcional si tu migración se llama 'usuarios')
    protected $table = 'usuarios';

    // CAMPOS PERMITIDOS PARA GUARDAR (Esto es lo que te faltaba)
    protected $fillable = [
        'nombre',
        'email',
    ];
}
