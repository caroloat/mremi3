<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Supervisor
        Usuario::create([
            'nombre' => 'Supervisor General',
            'username' => 'supervisor',
            'hashedPassword' => Hash::make('password123'),
            'rolUsuario' => 'supervisor',
            'estado' => 'activo',
        ]);

        // Aprobador
        Usuario::create([
            'nombre' => 'Aprobador Municipal',
            'username' => 'aprobador',
            'hashedPassword' => Hash::make('password123'),
            'rolUsuario' => 'aprobador',
            'estado' => 'activo',
        ]);

        // Registradores
        Usuario::create([
            'nombre' => 'Juan Pérez',
            'username' => 'juan.registrador',
            'hashedPassword' => Hash::make('password123'),
            'rolUsuario' => 'registrador',
            'estado' => 'activo',
        ]);

        Usuario::create([
            'nombre' => 'María González',
            'username' => 'maria.registrador',
            'hashedPassword' => Hash::make('password123'),
            'rolUsuario' => 'registrador',
            'estado' => 'activo',
        ]);
    }
}
