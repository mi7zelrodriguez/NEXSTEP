<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TransaccionPago extends Model {
    protected $table = 'transacciones_pago';
    protected $fillable = [
        'pedido_id', 'metodo_pago_id', 'referencia_transaccion',
        'monto', 'estado', 'respuesta_pasarela'
    ];
    protected $casts = ['respuesta_pasarela' => 'array'];

    public function pedido() {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
    public function metodoPago() {
        return $this->belongsTo(MetodoPago::class, 'metodo_pago_id');
    }
}