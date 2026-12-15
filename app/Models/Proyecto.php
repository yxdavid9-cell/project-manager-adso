<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory; // Permite usar Proyecto::factory()

    // Nombre explícito de la tabla (Laravel lo infiere, pero se declara por claridad).
    protected $table = 'proyectos';

    // Valores permitidos: se definen UNA sola vez y los reutilizan
    // el Form Request, el Factory y (por medio del controlador) las vistas.
    public const TIPOS = [
        'Aplicación web',
        'Aplicación móvil',
        'Sistema de información',
        'Automatización',
        'Comercio electrónico',
    ];

    public const ESTADOS = [
        'Formulación',
        'Desarrollo',
        'Pruebas',
        'Finalizado',
    ];

    // Protección contra asignación masiva: solo estos campos se pueden
    // llenar con create() o update(). "id" y los timestamps quedan fuera.
    protected $fillable = [
        'nombre',
        'codigo_proyecto',
        'referencia_registro',
        'responsable',
        'tipo_proyecto',
        'estado',
    ];
}