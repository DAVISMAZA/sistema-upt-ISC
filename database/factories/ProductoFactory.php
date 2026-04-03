<?php

namespace Database\Factories;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Genera un nombre de producto de 3 palabras 
            'nombre'       => fake()->unique()->words(3, true),
            
            // Genera dos párrafos de descripcion
            'descripcion'  => fake()->paragraph(2),
            
            // Genera un precio aleatorio entre 10 y 5000 con 2 decimales
            'precio'       => fake()->randomFloat(2, 10, 5000),
            
            // Genera un stock aleatorio entre 0 y 200 
            'stock'        => fake()->numberBetween(0, 200),
            
            // Relaciona el producto con una cat creada al momento 
            'categoria_id' => Categoria::factory(),
        ];
    }
}