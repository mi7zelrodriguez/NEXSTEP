<?php

namespace App\DTOs;

readonly class CarritoDTO
{
    /**
     * @param string $id
     * @param ItemCarritoDTO[] $items
     * @param float $totalGeneral
     * @param int $totalItems
     */
    public function __construct(
        public string $id,
        public array $items,
        public float $totalGeneral,
        public int $totalItems
    ) {}

    public static function fromModel($carrito): self
    {
        $itemDTOs = $carrito->items->map(fn($item) => ItemCarritoDTO::fromModel($item));

        return new self(
            id: $carrito->id,
            items: $itemDTOs->all(),
            totalGeneral: $itemDTOs->sum('subtotal'),
            totalItems: $itemDTOs->sum('cantidad')
        );
    }
}