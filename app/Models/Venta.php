<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'ventas';

    protected $fillable = [
        'numero_pedido',
        'user_id',
        'cliente_nombre',
        'cliente_email',
        'cliente_telefono',
        'cliente_direccion',
        'cliente_ciudad',
        'cliente_codigo_postal',
        'metodo_pago_id',
        'subtotal',
        'envio',
        'total',
        'estado'
    ];

    // Una venta tiene muchos detalles (productos comprados)
    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    // Pertenece a un método de pago
    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}