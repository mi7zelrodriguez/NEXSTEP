<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'productos';

    protected $fillable = [
        'marca_id', 'categoria_id', 'nombre', 'slug', 'descripcion', 
        'precio_base', 'esta_activo', 'es_destacado'
    ];

    protected $casts = [
        'precio_base' => 'decimal:2',
        'esta_activo' => 'boolean',
        'es_destacado' => 'boolean',
    ];

    // Relaciones
    public function variantes(): HasMany
    {
        return $this->hasMany(VarianteProducto::class, 'producto_id');
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(ImagenProducto::class, 'producto_id')->orderBy('orden');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class, 'marca_id');
    }

    // Lógica de Negocio: Obtener imagen principal
    public function getImagenPrincipalAttribute()
    {
        $imagen = $this->imagenes->where('es_principal', true)->first();
        return $imagen ? $imagen->ruta_imagen : 'img/placeholder.jpg';
    }
}