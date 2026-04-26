<?php

use App\Http\Controllers\QuechuaController;
use Illuminate\Support\Facades\Route;

// Redirige la raíz a login
Route::get('/', function () {
    return redirect('/login');
});

// Las rutas protegidas (requieren login)
Route::middleware(['auth'])->group(function () {
    Route::get('/categorias', [QuechuaController::class, 'index'])->name('categorias');
    Route::get('/juego/{id}', [QuechuaController::class, 'juego'])->name('juego');
});

// Después de login exitoso, redirigir a categorías
Route::get('/dashboard', function () {
    return redirect('/categorias');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/auth.php';