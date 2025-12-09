<?php

namespace App\DTOs;

readonly class ProductoDTO
{
    public function __construct(
        public int $id,
        public string $nombre,
        public string $slug,
        public float $precio,
        public string $imagenUrl,
        public string $categoria,
        public int $stockTotal, // Suma de variantes
        public bool $tieneStock
    ) {}

    public static function fromModel($modelo): self
    {
        // Calculamos stock total sumando variantes
        $stockTotal = $modelo->variantes->sum('stock_cantidad');

        return new self(
            id: $modelo->id,
            nombre: $modelo->nombre,
            slug: $modelo->slug,
            precio: (float) $modelo->precio_base,
            imagenUrl: $modelo->imagen_principal ?? '/img/default.jpg',
            categoria: $modelo->categoria->nombre ?? 'General',
            stockTotal: $stockTotal,
            tieneStock: $stockTotal > 0
        );
    }
}