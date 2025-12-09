<?php

namespace App\Services;

use App\Models\VarianteProducto;
use App\Models\HistorialInventario;
use Exception;
use Illuminate\Support\Facades\DB;

class GestorInventarioService
{
    /**
     * Verifica disponibilidad sin alterar datos.
     */
    public function validarStock(VarianteProducto $variante, int $cantidadSolicitada): void
    {
        if (!$variante->tieneStockSuficiente($cantidadSolicitada)) {
            throw new Exception("Stock insuficiente para el producto: {$variante->sku}. Solicitado: {$cantidadSolicitada}, Disponible: {$variante->stock_cantidad}");
        }
    }

    /**
     * Reduce el stock físico y genera auditoría (Venta).
     */
    public function descontarStock(VarianteProducto $variante, int $cantidad, string $motivo, ?int $usuarioId): void
    {
        DB::transaction(function () use ($variante, $cantidad, $motivo, $usuarioId) {
            // Bloqueo pesimista para evitar condiciones de carrera en alta concurrencia
            $varianteBloqueada = VarianteProducto::lockForUpdate()->find($variante->id);

            $this->validarStock($varianteBloqueada, $cantidad);

            $varianteBloqueada->decrement('stock_cantidad', $cantidad);

            $this->registrarAuditoria($variante->id, -$cantidad, $motivo, $usuarioId);
        });
    }

    /**
     * Devuelve stock al inventario (Cancelación/Devolución).
     */
    public function reponerStock(VarianteProducto $variante, int $cantidad, string $motivo, ?int $usuarioId): void
    {
        DB::transaction(function () use ($variante, $cantidad, $motivo, $usuarioId) {
            $variante->increment('stock_cantidad', $cantidad);
            
            // Registramos con cantidad positiva porque entra al almacén
            $this->registrarAuditoria($variante->id, $cantidad, $motivo, $usuarioId);
        });
    }

    /**
     * Registro privado de auditoría.
     */
    private function registrarAuditoria(int $varianteId, int $cambio, string $motivo, ?int $usuarioId): void
    {
        HistorialInventario::create([
            'variante_producto_id' => $varianteId,
            'cambio_cantidad'      => $cambio,
            'motivo'               => $motivo,
            'usuario_id'           => $usuarioId,
            'created_at'           => now()
        ]);
    }
}