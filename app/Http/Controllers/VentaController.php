<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Producto;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class VentaController extends Controller
{
    /**
     * Muestra el historial de ventas realizadas.
     */
    public function index()
    {
        $ventas = Venta::with('producto')->latest()->get();
        return view('ventas.index', compact('ventas'));
    }

    /**
     * Genera y descarga el reporte PDF.
     */
    public function descargarPDF()
    {
        // Traer las ventas del mes actual usando created_at
        $ventas = Venta::with('producto')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->get();

        // Calcular el total ganado
        $totalGanado = $ventas->sum('ganancia_total');

        // Cargar la vista y pasarle los datos
        $pdf = Pdf::loadView('ventas.reporte_pdf', [
            'ventas' => $ventas,
            'totalGanado' => $totalGanado
        ]);

        // Retornar la descarga
        return $pdf->download('reporte_ventas_mes.pdf');
    }

    /**
     * Elimina la venta y restaura el stock/estado del producto.
     */
    public function destroy(Venta $venta)
    {
        // Devolver el stock al producto
        $producto = $venta->producto;

        if ($producto) {
            $producto->stock += $venta->cantidad;
            // Actualizar estado dinámicamente
            $producto->estado = $producto->stock > 0 ? 'disponible' : 'vendido';
            $producto->save();
        }

        // Eliminar el registro de la venta
        $venta->delete();

        return back()->with('success', 'Venta eliminada correctamente.');
    }
}
