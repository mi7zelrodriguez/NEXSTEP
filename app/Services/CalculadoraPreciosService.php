<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\Cupon;
use Carbon\Carbon;
use Exception;

class CalculadoraPreciosService
{
    /**
     * Calcula todos los totales aplicando reglas de negocio, impuestos y descuentos.
     * * @param Carrito $carrito
     * @param string|null $codigoCupon Código del cupón enviado por el usuario
     * @return array
     */
    public function calcularTotales(Carrito $carrito, ?string $codigoCupon = null): array
    {
        if (!$carrito) {
            // Retornar valores en cero para no romper la vista si no hay carrito
            return [
                'subtotal' => 0.00, 'descuento' => 0.00, 'cupon_id' => null,
                'costo_envio' => 0.00, 'impuestos' => 0.00, 'gran_total' => 0.00
            ];
        }
        
        $subtotal = 0.00;

        // 1. Calcular Subtotal de Items
        foreach ($carrito->items as $item) {
            $variante = $item->variante;
            // Precio base + modificador de variante (ej: talla XXL +$2)
            $precioReal = $variante->producto->precio_base + $variante->modificador_precio;
            $subtotal += $precioReal * $item->cantidad;
        }

        // 2. Calcular Descuentos (Lógica implementada)
        $descuento = 0.00;
        $cuponAplicado = null;

        if ($codigoCupon) {
            $cupon = Cupon::where('codigo', $codigoCupon)->first();

            if ($this->esCuponValido($cupon)) {
                if ($cupon->tipo === 'fijo') {
                    $descuento = $cupon->valor;
                } elseif ($cupon->tipo === 'porcentaje') {
                    $descuento = $subtotal * ($cupon->valor / 100);
                }

                // El descuento no puede ser mayor al subtotal
                $descuento = min($descuento, $subtotal);
                $cuponAplicado = $cupon;
            }
        }

        // 3. Base Imponible (Subtotal - Descuento)
        $baseImponible = max(0, $subtotal - $descuento);

        // 4. Calcular Costo de Envío
        // Regla: Gratis si la base imponible > 100.00, sino 15.00
        $costoEnvio = $baseImponible >= 100.00 ? 0.00 : 15.00;

        // 5. Calcular Impuestos (IGV 18% sobre la base imponible + envío)
        // Nota: Depende de la legislación si el envío lleva impuesto. Asumimos que sí.
        $impuestos = ($baseImponible + $costoEnvio) * 0.18;

        // 6. Gran Total
        $granTotal = $baseImponible + $costoEnvio + $impuestos;

        return [
            'subtotal'      => round($subtotal, 2),
            // CORRECCIÓN: Usamos 'descuentos' (plural) para coincidir con la vista
            'descuentos'    => round($descuento, 2),
            'cupon_id'      => $cuponAplicado ? $cuponAplicado->id : null,
            'costo_envio'   => round($costoEnvio, 2),
            'impuestos'     => round($impuestos, 2),
            'gran_total'    => round($granTotal, 2)
        ];
    }

    /**
     * Valida si un cupón es apto para usarse.
     */
    private function esCuponValido(?Cupon $cupon): bool
    {
        if (!$cupon) {
            return false;
        }

        // Verificar expiración
        if ($cupon->expira_en && Carbon::now()->greaterThan($cupon->expira_en)) {
            return false;
        }

        // Verificar límite de usos globales
        if ($cupon->limite_usos !== null && $cupon->usos_actuales >= $cupon->limite_usos) {
            return false;
        }

        return true;
    }
}
