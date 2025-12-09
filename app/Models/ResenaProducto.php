<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ResenaProducto extends Model {
    protected $table = 'resenas_producto';
    protected $fillable = ['producto_id', 'usuario_id', 'calificacion', 'comentario', 'esta_aprobado'];
    protected $casts = ['esta_aprobado' => 'boolean'];

    public function usuario() {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}