<?php

namespace App\Services;

use App\Repositories\Contracts\PedidoRepositoryInterface;
use App\Repositories\Contracts\CarritoRepositoryInterface;
use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Cupon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Exception;

class CheckoutService
{
    protected $pedidoRepo;
    protected $carritoRepo;
    protected $calculadora;
    protected $inventario;

    public function __construct(
        PedidoRepositoryInterface $pedidoRepo,
        CarritoRepositoryInterface $carritoRepo,
        CalculadoraPreciosService $calculadora,
        GestorInventarioService $inventario
    ) {
        $this->pedidoRepo = $pedidoRepo;
        $this->carritoRepo = $carritoRepo;
        $this->calculadora = $calculadora;
        $this->inventario = $inventario;
    }

    /**
     * Procesa la compra completa.
     */
    public function procesarPedido(array $datosCliente, string $tokenSesion, ?int $usuarioId, ?string $codigoCupon = null): Pedido
    {
        return DB::transaction(function () use ($datosCliente, $tokenSesion, $usuarioId, $codigoCupon) {
            
            // A. Obtener Carrito con relaciones profundas
            $carrito = $this->carritoRepo->obtenerOCrear($tokenSesion, $usuarioId);
            $carrito->load('items.variante.producto');

            if ($carrito->items->isEmpty()) {
                throw new Exception("El carrito está vacío. No se puede procesar el pedido.");
            }

            // B. Calcular Totales
            $totales = $this->calculadora->calcularTotales($carrito, $codigoCupon);

            // C. Consumir Cupón (Si se aplicó uno válido)
            if ($totales['cupon_id']) {
                Cupon::where('id', $totales['cupon_id'])->increment('usos_actuales');
            }

            // D. Crear Cabecera del Pedido
            $pedido = $this->pedidoRepo->crear([
                'numero_pedido' => 'ORD-' . strtoupper(Str::random(12)),
                'usuario_id' => $usuarioId,
                'snapshot_direccion_envio' => $datosCliente, 
                
                // Financieros
                'total_items' => $totales['subtotal'],
                
                // CORRECCIÓN AQUÍ: Usamos 'descuentos' (plural) que viene de la calculadora
                'monto_descuento' => $totales['descuentos'], 
                
                'costo_envio' => $totales['costo_envio'],
                'impuestos' => $totales['impuestos'],
                'gran_total' => $totales['gran_total'],
                
                // Estados Iniciales
                'estado' => 'pendiente',
                'estado_pago' => 'no_pagado',
                'notas' => $datosCliente['notas'] ?? null
            ]);

            // E. Procesar Items (Stock y Detalles)
            foreach ($carrito->items as $item) {
                $variante = $item->variante;
                $producto = $variante->producto;

                // 1. Descontar Stock
                $motivoLog = "Venta Pedido #" . $pedido->numero_pedido;
                $this->inventario->descontarStock($variante, $item->cantidad, $motivoLog, $usuarioId);

                // 2. Snapshot de precios para este item
                $precioReal = $variante->producto->precio_base + $variante->modificador_precio;
                
                DetallePedido::create([
                    'pedido_id' => $pedido->id,
                    'variante_producto_id' => $variante->id,
                    'snapshot_nombre_producto' => $producto->nombre,
                    'snapshot_sku' => $variante->sku,
                    'snapshot_talla' => $variante->talla,
                    'cantidad' => $item->cantidad,
                    'precio_unitario' => $precioReal,
                    'total_linea' => $precioReal * $item->cantidad
                ]);
            }

            // F. Vaciar Carrito
            $this->carritoRepo->vaciar($carrito);

            return $pedido;
        });
    }
}