<?php
namespace App\Repositories\Contracts;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Collection;

interface PedidoRepositoryInterface {
    public function crear(array $datos): Pedido;
    public function encontrarPorNumero(string $numeroPedido): ?Pedido;
    public function obtenerPorUsuario(int $usuarioId): Collection;
    public function actualizarEstado(Pedido $pedido, string $nuevoEstado, ?string $comentario = null): bool;
}