<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductos = Producto::count();
        $totalVentas = Venta::count();
        $totalGanado = Venta::sum('ganancia_total'); // 👈 según tu BD
        $stockBajo = Producto::where('stock', '>', 0)
                             ->where('stock', '<=', 5)
                             ->count();

        return view('dashboard', compact(
            'totalProductos',
            'totalVentas',
            'totalGanado',
            'stockBajo'
        ));
    }
}
