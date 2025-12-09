<?php
namespace App\Repositories\Contracts;
use App\Models\Carrito;

interface CarritoRepositoryInterface {
    public function obtenerOCrear(string $tokenSesion, ?int $usuarioId = null): Carrito;
    public function agregarItem(Carrito $carrito, int $varianteId, int $cantidad): void;
    public function removerItem(Carrito $carrito, int $varianteId): void;
    public function vaciar(Carrito $carrito): void;
    public function sincronizarConUsuario(string $tokenSesion, int $usuarioId): void;
}