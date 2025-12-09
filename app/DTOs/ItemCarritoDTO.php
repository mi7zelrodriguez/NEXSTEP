<?php

namespace App\DTOs;

readonly class ItemCarritoDTO
{
    public function __construct(
        public int $varianteId,
        public int $productoId,
        public string $nombreProducto,
        public string $sku,
        public string $talla,
        public ?string $color,
        public string $imagenUrl,
        public float $precioUnitario,
        public int $cantidad,
        public float $subtotal
    ) {}

    public static function fromModel($item): self
    {
        // Asumiendo que $item es una instancia del modelo ItemCarrito con relaciones cargadas
        $variante = $item->variante;
        $producto = $variante->producto;
        
        // Lógica de precio: Precio base + modificador de variante
        $precioReal = $producto->precio_base + $variante->modificador_precio;

        return new self(
            varianteId: $variante->id,
            productoId: $producto->id,
            nombreProducto: $producto->nombre,
            sku: $variante->sku,
            talla: $variante->talla,
            color: $variante->color,
            imagenUrl: $producto->imagen_principal, // Usamos el accessor del modelo
            precioUnitario: (float) $precioReal,
            cantidad: $item->cantidad,
            subtotal: (float) ($precioReal * $item->cantidad)
        );
    }
}