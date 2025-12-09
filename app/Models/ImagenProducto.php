<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ImagenProducto extends Model {
    protected $table = 'imagenes_producto';
    protected $fillable = ['producto_id', 'ruta_imagen', 'es_principal', 'orden'];
    protected $casts = ['es_principal' => 'boolean'];

    public function producto() {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    // Accessor para URL completa
    protected function url(): Attribute {
        return Attribute::make(
            get: fn () => filter_var($this->ruta_imagen, FILTER_VALIDATE_URL) 
                ? $this->ruta_imagen 
                : asset('storage/' . $this->ruta_imagen)
        );
    }
}