<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Categoria>
 */
class CategoriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Genera un nombre de categoría único (ej: "Electrónica") 
            'nombre'      => fake()->unique()->word(), 
            
            // Genera una descripción realista de 8 palabras 
            'descripcion' => fake()->sentence(8),
        ];
    }
}
