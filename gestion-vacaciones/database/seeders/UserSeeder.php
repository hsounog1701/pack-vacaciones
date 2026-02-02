<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@vacaciones.com',
            'password' => 'admin',
            'rol' => 'admin',
        ]);

        // Advanced
        User::create([
            'name' => 'Gestor de Paquetes',
            'email' => 'advanced@vacaciones.com',
            'password' => 'advanced',
            'rol' => 'advanced',
        ]);

        // Usuario
        User::create([
            'name' => 'Usuario Demo',
            'email' => 'user@vacaciones.com',
            'password' => 'user',
            'rol' => 'user',
        ]);
    }
}