<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VarianteProducto extends Model
{
    use HasFactory;

    protected $table = 'variantes_producto';

    protected $fillable = [
        'producto_id', 'sku', 'talla', 'color', 
        'modificador_precio', 'stock_cantidad'
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    // Lógica de Dominio: Verificar Stock
    public function tieneStockSuficiente(int $cantidadRequerida): bool
    {
        return $this->stock_cantidad >= $cantidadRequerida;
    }
}