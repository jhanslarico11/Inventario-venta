<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- REDIRECCIÓN INICIAL ---
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

// --- DASHBOARD ---
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// --- RUTAS PROTEGIDAS POR AUTENTICACIÓN ---
Route::middleware('auth')->group(function () {

    // Perfil de Usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestión de Productos (CRUD completo)
    Route::resource('productos', ProductoController::class);
    Route::post('/productos/{id}/vender', [ProductoController::class, 'vender'])->name('productos.vender');

    // Gestión de Ventas (CRUD completo)
    Route::resource('ventas', VentaController::class);

    // Reporte PDF
    Route::get('/reporte-ventas-pdf', [VentaController::class, 'descargarPDF'])->name('ventas.pdf');

});

// --- AUTENTICACIÓN ---
require __DIR__.'/auth.php';

// --- DESACTIVAR REGISTRO PÚBLICO ---
// Al poner estas rutas al final, "anulamos" las que vienen dentro de auth.php
Route::get('/register', function() {
    return redirect('/login');
});
Route::post('/register', function() {
    return redirect('/login');
});
