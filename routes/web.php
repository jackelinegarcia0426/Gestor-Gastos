<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\TransaccionController;
use App\Http\Controllers\AuditoriaSaldoController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('categorias', CategoriaController::class);
    Route::resource('cuentas', CuentaController::class);
    Route::resource('transacciones', TransaccionController::class);
    Route::resource('auditorias', AuditoriaSaldoController::class)->only(['index']);
});

require __DIR__.'/auth.php';
