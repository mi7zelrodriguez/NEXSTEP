<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ItemCarrito extends Model {
    protected $table = 'items_carrito';
    protected $fillable = ['carrito_id', 'variante_producto_id', 'cantidad'];

    public function carrito() {
        return $this->belongsTo(Carrito::class, 'carrito_id');
    }
    public function variante() {
        return $this->belongsTo(VarianteProducto::class, 'variante_producto_id');
    }
}