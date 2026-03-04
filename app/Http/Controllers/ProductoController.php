<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductoController extends Controller
{
    /**
     * Muestra la lista de productos.
     */
    public function index()
    {
        // Trae los productos más recientes primero
        $productos = Producto::orderBy('id', 'desc')->get();
        return view('productos.index', compact('productos'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        return view('productos.create');
    }

    /**
     * Guarda el nuevo producto en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'marca' => 'required|string|max:255',
            'precio_compra' => 'required|numeric',
            'precio_venta' => 'required|numeric',
            'stock' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagenPath = $request->file('imagen')->store('productos', 'public');
        }

        Producto::create([
            'nombre' => $request->nombre,
            'marca' => $request->marca,
            'talla' => $request->talla,
            'color' => $request->color,
            'genero' => $request->genero,
            'descripcion' => $request->descripcion,
            'precio_compra' => $request->precio_compra,
            'precio_venta' => $request->precio_venta,
            'stock' => $request->stock,
            'imagen' => $imagenPath,
            'estado' => $request->estado ?? 'disponible',
        ]);

        return redirect()->route('productos.index')->with('success', 'Producto creado con éxito.');
    }

    /**
     * Muestra un producto específico.
     */
    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    /**
     * Muestra el formulario para editar un producto.
     */
    public function edit(Producto $producto)
    {
        return view('productos.edit', compact('producto'));
    }

    /**
     * Actualiza el producto en la base de datos.
     */
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'precio_venta' => 'required|numeric',
            'stock' => 'required|integer',
            'imagen' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return redirect()->route('productos.index')->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina el producto de la base de datos.
     */
    public function destroy(Producto $producto)
    {
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
    }

    /**
     * Procesa la venta de un producto.
     */
    public function vender(Request $request, $id)
    {
        $producto = Producto::findOrFail($id);
        $cantidad = $request->cantidad;

        if ($cantidad > $producto->stock) {
            return back()->with('error', 'Stock insuficiente');
        }

        // Captura del precio dinámico y cálculo de ganancias
        $precioVentaReal = $request->precio_venta;
        $gananciaUnit = $precioVentaReal - $producto->precio_compra;
        $gananciaTotal = $gananciaUnit * $cantidad;

        // Registro de la venta con el precio real capturado
        Venta::create([
            'producto_id' => $producto->id,
            'cantidad' => $cantidad,
            'precio_venta' => $precioVentaReal,
            'ganancia_unitaria' => $gananciaUnit,
            'ganancia_total' => $gananciaTotal,
            'fecha' => now(),
        ]);

        $producto->stock -= $cantidad;

        if ($producto->stock == 0) {
            $producto->estado = 'vendido';
        }

        $producto->save();

        return redirect()->route('productos.index')->with('success', 'Venta realizada con éxito.');
    }
}
