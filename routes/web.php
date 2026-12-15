<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProyectoController;
use Illuminate\Support\Facades\Route;

// La raíz envía a /proyectos; si no hay sesión activa, el middleware auth redirige a /login.
Route::redirect('/', '/proyectos');

// Todas las rutas del módulo de proyectos y perfil requieren sesión iniciada en el servidor.
Route::middleware('auth')->group(function () {
    Route::resource('proyectos', ProyectoController::class);

    // Rutas de perfil de Breeze conservadas por compatibilidad con el layout principal.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze redirige a route('dashboard') tras iniciar sesión o registrarse; apunta al listado principal.
Route::get('/dashboard', fn () => to_route('proyectos.index'))
    ->middleware('auth')
    ->name('dashboard');

// Rutas de autenticación (login, registro, recuperación, logout) generadas por Breeze.
require __DIR__.'/auth.php';