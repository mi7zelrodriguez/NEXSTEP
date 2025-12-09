<?php
namespace App\Repositories\Eloquent;
use App\Repositories\Contracts\CarritoRepositoryInterface;
use App\Models\Carrito;
use App\Models\ItemCarrito;

class EloquentCarritoRepository implements CarritoRepositoryInterface {
    
    public function obtenerOCrear(string $tokenSesion, ?int $usuarioId = null): Carrito {
        $query = Carrito::query();
        
        if ($usuarioId) {
            $query->where('usuario_id', $usuarioId);
        } else {
            $query->where('token_sesion', $tokenSesion);
        }

        return $query->firstOrCreate([
            'usuario_id' => $usuarioId,
            'token_sesion' => $usuarioId ? null : $tokenSesion // Si hay usuario, el token es secundario
        ]);
    }

    public function agregarItem(Carrito $carrito, int $varianteId, int $cantidad): void {
        $item = $carrito->items()->where('variante_producto_id', $varianteId)->first();

        if ($item) {
            $item->increment('cantidad', $cantidad);
        } else {
            $carrito->items()->create([
                'variante_producto_id' => $varianteId,
                'cantidad' => $cantidad
            ]);
        }
    }

    public function removerItem(Carrito $carrito, int $varianteId): void {
        $carrito->items()->where('variante_producto_id', $varianteId)->delete();
    }

    public function vaciar(Carrito $carrito): void {
        $carrito->items()->delete();
    }

    // Merge del carrito de invitado al loguearse
    public function sincronizarConUsuario(string $tokenSesion, int $usuarioId): void {
        $carritoInvitado = Carrito::where('token_sesion', $tokenSesion)->with('items')->first();
        
        if ($carritoInvitado) {
            $carritoUsuario = $this->obtenerOCrear($tokenSesion, $usuarioId); // Obtiene el del usuario o crea uno nuevo
            
            // Mover items
            foreach($carritoInvitado->items as $item) {
                $this->agregarItem($carritoUsuario, $item->variante_producto_id, $item->cantidad);
            }
            
            $carritoInvitado->delete(); // Eliminar el temporal
        }
    }
}