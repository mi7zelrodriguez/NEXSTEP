<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Comprobante extends Model {
    protected $table = 'comprobantes';
    protected $fillable = [
        'pedido_id', 'tipo', 'serie', 'correlativo', 
        'ruc_receptor', 'razon_social_receptor', 
        'ruta_pdf', 'ruta_xml', 'respuesta_sunat',
        'total_gravado', 'total_igv', 'total_final', 'emitido_en'
    ];
    protected $casts = [
        'respuesta_sunat' => 'array', 
        'emitido_en' => 'datetime'
    ];

    public function pedido() {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
}