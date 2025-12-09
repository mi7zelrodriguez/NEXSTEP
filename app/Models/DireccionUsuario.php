<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DireccionUsuario extends Model {
    use SoftDeletes;
    protected $table = 'direcciones_usuario';
    protected $fillable = [
        'usuario_id', 'alias', 'nombre_destinatario', 
        'direccion_linea_1', 'direccion_linea_2', 'ciudad', 
        'provincia', 'codigo_postal', 'codigo_pais', 
        'es_envio_predeterminado', 'es_facturacion_predeterminada'
    ];
    protected $casts = [
        'es_envio_predeterminado' => 'boolean',
        'es_facturacion_predeterminada' => 'boolean'
    ];

    // Accessor para dirección completa en una línea
    public function getDireccionCompletaAttribute(): string {
        return "{$this->direccion_linea_1}, {$this->ciudad}, {$this->codigo_postal}";
    }
}