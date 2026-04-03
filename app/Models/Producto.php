<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany; // + Importación necesaria

class Producto extends Model
{
    use HasFactory;

    /**
     * Los atributos que se pueden asignar masivamente.
     */
    protected $fillable = [
        'nombre',
        'categoria_id',
        'precio',
        'stock',
        'descripcion'
    ];

    /**
     * Relación con la categoría (Práctica 5).
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Relación para la Práctica 19 (Favoritos)
     * Permite saber qué usuarios tienen este producto en favoritos.
     */
    public function usuarios(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favoritos');
    }
}
