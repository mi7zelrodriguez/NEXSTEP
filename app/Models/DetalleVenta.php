<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    use HasFactory;

    protected $table = 'detalle_ventas';

    protected $fillable = [
        'venta_id', 'producto_id', 'cantidad', 
        'precio_unitario', 'talla'
    ];

    // Calculamos el subtotal automáticamente si lo necesitamos en código
    public function getSubtotalAttribute()
    {
        return $this->cantidad * $this->precio_unitario;
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }
}