<?php
namespace App\Repositories\Eloquent;
use App\Repositories\Contracts\PedidoRepositoryInterface;
use App\Models\Pedido;
use App\Models\HistorialPedido;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EloquentPedidoRepository implements PedidoRepositoryInterface {
    
    public function crear(array $datos): Pedido {
        // La creación de un pedido suele ser compleja, aquí solo guardamos la cabecera.
        // Los detalles se manejan transaccionalmente en el Servicio, no en el repositorio.
        return Pedido::create($datos);
    }

    public function encontrarPorNumero(string $numeroPedido): ?Pedido {
        return Pedido::with(['detalles.variante.producto', 'usuario'])
                     ->where('numero_pedido', $numeroPedido)
                     ->firstOrFail();
    }

    public function obtenerPorUsuario(int $usuarioId): Collection {
        return Pedido::where('usuario_id', $usuarioId)
                     ->orderBy('created_at', 'desc')
                     ->get();
    }

    public function actualizarEstado(Pedido $pedido, string $nuevoEstado, ?string $comentario = null): bool {
        return DB::transaction(function() use ($pedido, $nuevoEstado, $comentario) {
            $estadoAnterior = $pedido->estado;
            
            $pedido->update(['estado' => $nuevoEstado]);

            HistorialPedido::create([
                'pedido_id' => $pedido->id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $nuevoEstado,
                'comentario' => $comentario
            ]);

            return true;
        });
    }
}