<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProyectoController;
use Illuminate\Support\Facades\Route;

// La raíz envía a /proyectos. Si no hay sesión, el middleware auth
// de esa ruta lo manda a /login.
Route::redirect('/', '/proyectos');

// Las 7 rutas Resource quedan protegidas desde el SERVIDOR con auth.
Route::middleware('auth')->group(function () {
    Route::resource('proyectos', ProyectoController::class);

    // Rutas de perfil que trae Breeze (se conservan; el layout de Breeze las usa).
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Breeze redirige a route('dashboard') tras login/registro.
// Se conserva el nombre, pero el destino real es el módulo de proyectos.
Route::get('/dashboard', fn () => redirect()->route('proyectos.index'))
    ->middleware('auth')
    ->name('dashboard');

// Rutas de login, registro, logout, etc. generadas por Breeze.
require __DIR__.'/auth.php';