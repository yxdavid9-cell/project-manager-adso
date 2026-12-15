<?php

namespace Database\Seeders;

use App\Models\Proyecto;
use Illuminate\Database\Seeder;

class ProyectoSeeder extends Seeder
{
    public function run(): void
    {
        // 60 registros: supera el mínimo de 50 con margen (P04),
        // y da 6 páginas de 10 para probar la paginación (P36).
        Proyecto::factory()->count(60)->create();
    }
}