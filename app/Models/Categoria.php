<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Necesario para usar factories
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory; // Permite que el Seeder use Categoria::factory()

    // Campos que permitimos llenar masivamente
    protected $fillable = ['nombre', 'descripcion'];

    // Relación: Una categoría tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}