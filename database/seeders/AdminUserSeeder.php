<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Usamos updateOrCreate para evitar errores si lo corres dos veces [cite: 42, 48]
        User::updateOrCreate(
            ['email' => 'admin@uptex.edu.mx'], // [cite: 42]
            [
                'name'     => 'Administrador', // [cite: 42]
                'password' => Hash::make('12345678'), // Contraseña segura [cite: 42]
                'rol'      => 'admin', // [cite: 42, 58]
            ]
        );
    }
}
