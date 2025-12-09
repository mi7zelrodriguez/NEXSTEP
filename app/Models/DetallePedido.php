<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model {
    protected $table = 'detalles_pedido';
    protected $fillable = [
        'pedido_id', 'variante_producto_id', 
        'snapshot_nombre_producto', 'snapshot_sku', 'snapshot_talla',
        'cantidad', 'precio_unitario', 'total_linea'
    ];

    public function pedido() {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
    // Opcional: Relación blanda (puede ser null si se borró el producto)
    public function variante() {
        return $this->belongsTo(VarianteProducto::class, 'variante_producto_id');
    }
}