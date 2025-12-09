<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    protected $fillable = [
        'numero_pedido', 'usuario_id', 'snapshot_direccion_envio',
        'total_items', 'costo_envio', 'gran_total',
        'estado', 'estado_pago', 'notas'
    ];

    protected $casts = [
        'snapshot_direccion_envio' => 'array', // Convertir JSON a Array automáticamente
        'gran_total' => 'decimal:2',
    ];

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}