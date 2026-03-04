<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Buena práctica incluirlo
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $fillable = [
        'producto_id',
        'cantidad',
        'precio_venta',
        'ganancia_unitaria',
        'ganancia_total',
        'fecha',
    ];

    /**
     * Relación: Una venta pertenece a un producto.
     */
    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}
