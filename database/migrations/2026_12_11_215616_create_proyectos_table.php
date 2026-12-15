<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * up(): construye la tabla. Se ejecuta con "php artisan migrate".
     */
    public function up(): void
    {
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id();                                        // BIGINT UNSIGNED autoincremental, PK
            $table->string('nombre', 120);                       // VARCHAR(120) obligatorio
            $table->string('codigo_proyecto', 40)->unique();     // VARCHAR(40) obligatorio y UNIQUE
            $table->string('referencia_registro', 120)->unique();// VARCHAR(120) obligatorio y UNIQUE
            $table->string('responsable', 120);                  // VARCHAR(120) obligatorio
            $table->string('tipo_proyecto', 80);                 // VARCHAR(80) obligatorio
            $table->string('estado', 30);                        // VARCHAR(30) obligatorio
            $table->timestamps();                                // created_at y updated_at automáticos
        });
    }

    /**
     * down(): revierte lo que hizo up(). Se ejecuta con "php artisan migrate:rollback".
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};