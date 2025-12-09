<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios'; // Tabla en español

    protected $fillable = [
        'rol_id', 
        'nombre', 
        'email', 
        'password', 
        'telefono', 
        'esta_activo'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        'email_verificado_en' => 'datetime',
        'password' => 'hashed',
        'esta_activo' => 'boolean',
    ];

    // --- RELACIONES ---

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function direcciones(): HasMany
    {
        return $this->hasMany(DireccionUsuario::class, 'usuario_id');
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class, 'usuario_id');
    }

    // --- MÉTODOS DE DOMINIO (Aquí está la solución) ---

    /**
     * Verifica si el usuario tiene el rol de administrador.
     * Uso: if (Auth::user()->esAdmin()) { ... }
     */
    public function esAdmin(): bool
    {
        // Verifica que exista la relación y que el nombre del rol sea 'admin'
        // Usamos el operador nullsafe (?) por si el usuario no tiene rol asignado
        return $this->rol && $this->rol->nombre === 'admin';
    }

    /**
     * Verifica si es un cliente normal.
     */
    public function esCliente(): bool
    {
        return $this->rol?->nombre === 'cliente';
    }
}