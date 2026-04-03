<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CategoriaController; 
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController; 
use App\Models\ActivityLog; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUDs de Prácticas anteriores
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('categorias', CategoriaController::class);
    Route::resource('productos', ProductoController::class);

    // Práctica 15: Actividad
    Route::get('/actividad', function() {
        $logs = ActivityLog::with('user')->latest()->take(50)->get();
        return view('actividad.index', compact('logs'));
    })->name('actividad.index');

    // Práctica 16: Reportes
    Route::post('/reportes/csv', [ProductoController::class, 'exportarCsv'])->name('reportes.csv');

    // --- PRÁCTICA 18: CARRITO (Corregido) ---
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('/carrito/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
    Route::patch('/carrito/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');
    Route::delete('/carrito/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
    Route::delete('/carrito-vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
});

require __DIR__.'/auth.php';