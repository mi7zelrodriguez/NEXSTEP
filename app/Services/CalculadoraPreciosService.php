<?php

namespace App\Services;

use App\Models\Carrito;
use App\Models\Cupon;
use Carbon\Carbon;

class CalculadoraPreciosService
{
    public function calcularTotales(?Carrito $carrito, ?string $codigoCupon = null): array
    {
        if (!$carrito || $carrito->items->isEmpty()) {
            return [
                'subtotal'      => 0.00,
                'descuentos'    => 0.00,
                'cupon_id'      => null,
                'costo_envio'   => 0.00,
                'impuestos'     => 0.00,
                'gran_total'    => 0.00
            ];
        }

        $subtotal = 0.00;

        // 1. Calcular Subtotal recorriendo los items del modelo
        foreach ($carrito->items as $item) {
            if ($item->variante && $item->variante->producto) {
                $precioUnitario = $item->variante->producto->precio_base + ($item->variante->modificador_precio ?? 0);
                $subtotal += $precioUnitario * $item->cantidad;
            }
        }

        // 2. Calcular Descuentos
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
                $descuento = min($descuento, $subtotal);
                $cuponAplicado = $cupon;
            }
        }

        // 3. Base Imponible
        $baseImponible = max(0, $subtotal - $descuento);

        // 4. Calcular Envío
        $costoEnvio = $baseImponible >= 100.00 ? 0.00 : 15.00;

        // 5. Calcular Impuestos (18%)
        $tasaImpuesto = 0.18;
        $impuestos = ($baseImponible + $costoEnvio) * $tasaImpuesto;

        // 6. Gran Total
        $granTotal = $baseImponible + $costoEnvio + $impuestos;

        return [
            'subtotal'      => round($subtotal, 2),
            'descuentos'    => round($descuento, 2),
            'cupon_id'      => $cuponAplicado ? $cuponAplicado->id : null,
            'costo_envio'   => round($costoEnvio, 2),
            'impuestos'     => round($impuestos, 2), // <--- Valor crítico corregido
            'gran_total'    => round($granTotal, 2)
        ];
    }

    private function esCuponValido(?Cupon $cupon): bool
    {
        if (!$cupon) return false;
        if ($cupon->expira_en && Carbon::now()->greaterThan($cupon->expira_en)) return false;
        if ($cupon->limite_usos !== null && $cupon->usos_actuales >= $cupon->limite_usos) return false;
        return true;
    }
}
