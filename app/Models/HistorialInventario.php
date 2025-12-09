<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HistorialInventario extends Model {
    protected $table = 'historial_inventario';
    protected $fillable = ['variante_producto_id', 'cambio_cantidad', 'motivo', 'usuario_id'];
    
    // No necesitamos relaciones complejas, es un log
}