<?php

namespace Database\Seeders;

use App\Models\Categoria; 
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Esta línea crea exactamente 10 registros en la tabla categorias 
        Categoria::factory(10)->create(); 
    }
}