<?php

namespace App\Policies;

use App\Models\Usuario; // Asegúrate que coincida con tu modelo
use Illuminate\Auth\Access\HandlesAuthorization;

class UsuarioPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario autenticado puede ver/editar el modelo de otro usuario.
     */
    public function update(Usuario $authUser, Usuario $targetUser)
    {
        // Solo puedes editar tu propio perfil
        // O si eres Admin (opcional, depende de tu lógica)
        return $authUser->id === $targetUser->id || $authUser->esAdmin();
    }

    // Si tuvieras una vista para ver perfiles de otros:
    public function view(Usuario $authUser, Usuario $targetUser)
    {
        return $authUser->id === $targetUser->id || $authUser->esAdmin();
    }
}
