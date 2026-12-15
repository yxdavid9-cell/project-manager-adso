<?php

namespace Database\Factories;

use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProyectoFactory extends Factory
{
    public function definition(): array
    {
        // Nombres coherentes: "<acción> de <objeto>"
        $acciones = ['Gestión', 'Control', 'Seguimiento', 'Plataforma', 'Automatización', 'Portal'];
        $objetos  = [
            'inventarios', 'citas médicas', 'pedidos', 'biblioteca', 'asistencia',
            'ventas', 'mantenimiento', 'reservas', 'tareas', 'facturación',
            'eventos', 'activos',
        ];

        return [
            'nombre' => $this->faker->randomElement($acciones) . ' de ' . $this->faker->randomElement($objetos),

            // unique() evita que Faker repita el valor dentro de la misma ejecución.
            'codigo_proyecto'     => 'PRY-' . $this->faker->unique()->numerify('######'),
            'referencia_registro' => 'REG-' . $this->faker->unique()->numerify('##########'),

            'responsable'   => $this->faker->name(),
            'tipo_proyecto' => $this->faker->randomElement(Proyecto::TIPOS),
            'estado'        => $this->faker->randomElement(Proyecto::ESTADOS),
        ];
    }
}