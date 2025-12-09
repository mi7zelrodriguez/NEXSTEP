<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class MetodoPago extends Model {
    protected $table = 'metodos_pago';
    protected $fillable = ['nombre', 'codigo', 'instrucciones', 'esta_activo'];
    protected $casts = ['esta_activo' => 'boolean'];
    
    // No definimos relación a transacciones aquí para evitar carga innecesaria, 
    // pero se podría si fuera necesario para reportes.
}