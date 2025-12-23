<?php

namespace App\Policies;

use App\Models\Pedido;
use App\Models\Usuario; // O App\Models\Usuario si cambiaste el nombre del modelo por defecto
use Illuminate\Auth\Access\HandlesAuthorization;

class PedidoPolicy
{
    use HandlesAuthorization;

    /**
     * Determina si el usuario puede ver el pedido.
     */
    public function view(Usuario $user, Pedido $pedido)
    {
        // Regla: El ID del usuario logueado debe coincidir con el usuario_id del pedido
        return $user->id === $pedido->usuario_id;
    }
}
