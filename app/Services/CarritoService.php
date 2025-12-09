<?php

namespace App\Services;

use App\Repositories\Contracts\CarritoRepositoryInterface;
use App\Models\VarianteProducto;
use App\DTOs\CarritoDTO;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Exception;

class CarritoService
{
    protected $carritoRepo;

    public function __construct(CarritoRepositoryInterface $carritoRepo)
    {
        $this->carritoRepo = $carritoRepo;
    }

    /**
     * Obtiene el token de sesión o genera uno nuevo si no existe.
     */
    private function obtenerTokenSesion(): string
    {
        if (!Session::has('carrito_token')) {
            Session::put('carrito_token', (string) Str::uuid());
        }
        return Session::get('carrito_token');
    }

    /**
     * Devuelve el DTO del carrito actual listo para la vista.
     */
    public function obtenerCarritoActual(?int $usuarioId): CarritoDTO
    {
        $token = $this->obtenerTokenSesion();
        $carrito = $this->carritoRepo->obtenerOCrear($token, $usuarioId);
        
        // Cargar relaciones necesarias para el DTO
        $carrito->load(['items.variante.producto']);

        return CarritoDTO::fromModel($carrito);
    }

    public function agregarItem(int $varianteId, int $cantidad, ?int $usuarioId): void
    {
        // 1. Validación de Negocio: ¿Existe la variante?
        $variante = VarianteProducto::find($varianteId);
        if (!$variante) {
            throw new Exception("La variante del producto no existe.");
        }

        // 2. Validación de Negocio: Stock
        if (!$variante->tieneStockSuficiente($cantidad)) {
            throw new Exception("Stock insuficiente. Solo quedan {$variante->stock_cantidad} unidades.");
        }

        // 3. Orquestación: Guardar en repositorio
        $token = $this->obtenerTokenSesion();
        $carrito = $this->carritoRepo->obtenerOCrear($token, $usuarioId);
        
        $this->carritoRepo->agregarItem($carrito, $varianteId, $cantidad);
    }

    public function removerItem(int $varianteId, ?int $usuarioId): void
    {
        $token = $this->obtenerTokenSesion();
        $carrito = $this->carritoRepo->obtenerOCrear($token, $usuarioId);
        
        $this->carritoRepo->removerItem($carrito, $varianteId);
    }

    public function vaciarCarrito(?int $usuarioId): void
    {
        $token = $this->obtenerTokenSesion();
        $carrito = $this->carritoRepo->obtenerOCrear($token, $usuarioId);
        
        $this->carritoRepo->vaciar($carrito);
    }

    /**
     * Sincroniza el carrito de invitado con el de usuario al hacer login.
     */
    public function fusionarCarritoAlLogin(int $usuarioId): void
    {
        $token = $this->obtenerTokenSesion();
        $this->carritoRepo->sincronizarConUsuario($token, $usuarioId);
    }
}