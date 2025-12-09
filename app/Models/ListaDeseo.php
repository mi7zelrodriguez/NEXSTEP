<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ListaDeseo extends Model {
    protected $table = 'listas_deseos';
    protected $fillable = ['usuario_id', 'producto_id'];

    public function producto() {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}