<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VacacionController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Ruta principal
Route::get('/', function () {
    return redirect()->route('vacaciones.index');
});

// Ruta dashboard
Route::get('/dashboard', function () {
    return redirect()->route('vacaciones.index');
})->middleware(['auth'])->name('dashboard');

// Ruta pública: listado de vacaciones
Route::get('/vacaciones', [VacacionController::class, 'index'])->name('vacaciones.index');

// Rutas protegidas con autenticación
Route::middleware('auth')->group(function () {
    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Reservas solo usuarios autenticados
    Route::post('/vacaciones/{vacacion}/reservar', [ReservaController::class, 'store'])->name('reservas.store');
    Route::get('/mis-reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('reservas.destroy');

    // Comentarios solo usuarios autenticados
    Route::post('/vacaciones/{vacacion}/comentarios', [ComentarioController::class, 'store'])->name('comentarios.store');
    Route::delete('/comentarios/{comentario}', [ComentarioController::class, 'destroy'])->name('comentarios.destroy');

    // Gestión de paquetes (solo admin y advanced)
    Route::middleware('advanced')->group(function () {
        Route::get('/vacaciones/create', [VacacionController::class, 'create'])->name('vacaciones.create');
        Route::post('/vacaciones', [VacacionController::class, 'store'])->name('vacaciones.store');
        Route::get('/vacaciones/{vacacion}/edit', [VacacionController::class, 'edit'])->name('vacaciones.edit');
        Route::put('/vacaciones/{vacacion}', [VacacionController::class, 'update'])->name('vacaciones.update');
        Route::delete('/vacaciones/{vacacion}', [VacacionController::class, 'destroy'])->name('vacaciones.destroy');
    });

    // Panel de administración solo admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::put('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.update-role');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    });
});

Route::get('/vacaciones/{vacacion}', [VacacionController::class, 'show'])->name('vacaciones.show');

require __DIR__.'/auth.php';