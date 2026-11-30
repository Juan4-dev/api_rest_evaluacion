<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $rol = Rol::query()->firstOrCreate(['name' => 'administrador']);

        Usuario::query()->updateOrCreate(
            ['email' => 'admin@api.com'],
            [
                'name' => 'Administrador',
                'password' => 'Admin12345',
                'rol_id' => $rol->id,
                'email_verified_at' => now(),
            ]
        );
    }
}