<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids; // Importante para UUID

class Carrito extends Model {
    use HasUuids; // Usa UUID en lugar de ID autoincremental
    protected $table = 'carritos';
    protected $fillable = ['usuario_id', 'token_sesion'];

    public function items() {
        return $this->hasMany(ItemCarrito::class, 'carrito_id');
    }
    
    public function usuario() {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Lógica de Negocio: Calcular total actual
    public function calcularTotal(): float {
        return $this->items->sum(function($item) {
            return $item->cantidad * $item->variante->producto->precio_base; 
            // Nota: Aquí se debería sumar modificadores de precio de variante si existen
        });
    }
}