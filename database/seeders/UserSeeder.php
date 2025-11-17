<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario administrador
        User::create([
            'name' => 'Admin Principal',
            'email' => 'admin@grupo3.com',
            'password' => 'admin123',
            'telefono' => '0987654321',
            'perfil' => 'admin',
        ]);

        // Usuario editor
        User::create([
            'name' => 'Editor Usuario',
            'email' => 'editor@grupo3.com',
            'password' => 'editor123',
            'telefono' => '0912345678',
            'perfil' => 'editor',
        ]);

        // Usuario normal
        User::create([
            'name' => 'Usuario Normal',
            'email' => 'user@grupo3.com',
            'password' => 'user123',
            'telefono' => '0987654123',
            'perfil' => 'user',
        ]);
    }
}
