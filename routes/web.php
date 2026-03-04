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

// --- RUTAS PROTEGIDAS (AUTH) ---
Route::middleware('auth')->group(function () {

    // Perfil de Usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Inventario de Productos
    Route::resource('productos', ProductoController::class);
    Route::post('/productos/{id}/vender', [ProductoController::class, 'vender'])->name('productos.vender');

    // Gestión de Ventas
    Route::get('/ventas', [VentaController::class, 'index'])->name('ventas.index');
    Route::get('/ventas/pdf', [VentaController::class, 'descargarPDF'])->name('ventas.pdf');

    // Ruta de eliminación (Si usas el middleware 'role:admin' asegúrate de tenerlo configurado)
    Route::delete('/ventas/{venta}', [VentaController::class, 'destroy'])
        ->name('ventas.destroy');
        // ->middleware('role:admin'); // Descomenta esta línea si ya tienes el middleware de roles
});

require __DIR__.'/auth.php';
