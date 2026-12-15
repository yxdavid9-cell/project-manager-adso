<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 3 cuentas ficticias de laboratorio para probar sesiones independientes.
        // Hash::make guarda la contraseña como hash (nunca en texto plano).
        $usuarios = [
            ['name' => 'Usuario Uno',  'email' => 'usuario1@example.com'],
            ['name' => 'Usuario Dos',  'email' => 'usuario2@example.com'],
            ['name' => 'Usuario Tres', 'email' => 'usuario3@example.com'],
        ];

        foreach ($usuarios as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name'              => $u['name'],
                    'password'          => Hash::make('laboratorio123'), // solo para laboratorio local
                    'email_verified_at' => now(),
                ]
            );
        }

        // Datos de proyectos
        $this->call([
            ProyectoSeeder::class,
        ]);
    }
}