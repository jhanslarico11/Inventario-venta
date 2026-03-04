<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    //
    protected $fillable = [
    'nombre',
    'marca',
    'talla',
    'color',
    'genero',
    'descripcion',
    'imagen',
    'precio_compra',
    'precio_venta',
    'stock',
    'estado',
];
public function getGananciaAttribute()
{
    return $this->precio_venta - $this->precio_compra;
}
public function ventas()
{
    return $this->hasMany(Venta::class);
}
}

