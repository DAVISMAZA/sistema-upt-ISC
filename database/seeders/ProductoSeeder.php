<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 50 productos distribuidos entre las categorias existentes
        Producto::factory(50)->create([
            'categoria_id' => fn() => Categoria::inRandomOrder()->first()->id,
        ]);
    }
}