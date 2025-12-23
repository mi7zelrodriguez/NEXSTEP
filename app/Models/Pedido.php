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
        'numero_pedido',
        'usuario_id',
        'snapshot_direccion_envio',

        // --- CORRECCIÓN AQUÍ ---
        // Agregamos los campos que faltaban para permitir que se guarden
        'total_items',
        'costo_envio',
        'monto_descuento', // Faltaba este
        'impuestos',       // ¡Faltaba este! Por eso salía en 0.00
        'gran_total',
        // -----------------------

        'estado',
        'estado_pago',
        'notas'
    ];

    protected $casts = [
        'snapshot_direccion_envio' => 'array',
        'gran_total' => 'decimal:2',
        'impuestos' => 'decimal:2',      // Aseguramos que se lea como decimal
        'monto_descuento' => 'decimal:2',
        'total_items' => 'decimal:2',
        'costo_envio' => 'decimal:2',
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
