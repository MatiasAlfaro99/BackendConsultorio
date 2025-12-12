<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. EL DIRECTOR (Rol: director)
        User::create([
            'name' => 'Director General',
            'email' => 'director@cesfam.cl',
            'password' => Hash::make('password'),
            'role' => 'director', // <--- IMPORTANTE
            'cargo' => 'Director CESFAM',
        ]);

        // 2. EL JEFE (Rol: jefe)
        $jefe = User::create([
            'name' => 'Jefe Administrativo',
            'email' => 'jefe@cesfam.cl',
            'password' => Hash::make('password'),
            'role' => 'jefe', // <--- IMPORTANTE
            'cargo' => 'Jefe de Finanzas',
        ]);

        // 3. EL FUNCIONARIO (Rol: funcionario) - JUAN
        User::create([
            'name' => 'Juan Perez',
            'email' => 'juan@cesfam.cl',
            'password' => Hash::make('password'),
            'role' => 'funcionario', // <--- IMPORTANTE
            'cargo' => 'Administrativo',
            'jefe_id' => $jefe->id,
        ]);
    }
}
