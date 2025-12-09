<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CarritoService;
use App\Services\CalculadoraPreciosService;
use App\Services\CheckoutService;
use App\Http\Requests\ProcesarCheckoutRequest;
use App\Models\MetodoPago; // Solo para listar en la vista
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Exception;

class CheckoutController extends Controller
{
    protected $carritoService;
    protected $calculadora;
    protected $checkoutService;

    public function __construct(
        CarritoService $carritoService,
        CalculadoraPreciosService $calculadora,
        CheckoutService $checkoutService
    ) {
        $this->carritoService = $carritoService;
        $this->calculadora = $calculadora;
        $this->checkoutService = $checkoutService;
    }

    public function index()
    {
        // 1. Obtener datos limpios (DTO) para la vista
        // Esto asegura que el carrito exista en BD gracias al servicio
        $carritoDTO = $this->carritoService->obtenerCarritoActual(Auth::id());

        if (count($carritoDTO->items) === 0) {
            return redirect()->route('catalogo')->with('error', 'Tu carrito está vacío');
        }

        // 2. Obtener el MODELO real para la calculadora
        // CORRECCIÓN CRÍTICA: Buscar por Usuario O por Token
        $query = \App\Models\Carrito::query();

        if (Auth::check()) {
            // Si está logueado, buscamos su carrito
            $query->where('usuario_id', Auth::id());
        } else {
            // Si es invitado, buscamos por el token
            $token = Session::get('carrito_token');
            $query->where('token_sesion', $token);
        }

        $carritoModelo = $query->first();

        // Doble seguridad: Si por alguna razón extraña sigue siendo null (ej: borrado manual de BD)
        if (!$carritoModelo) {
            return redirect()->route('catalogo')->with('error', 'Error de sesión de carrito. Intenta añadir los productos nuevamente.');
        }

        // 3. Calcular Totales
        $totales = $this->calculadora->calcularTotales($carritoModelo);
        $metodosPago = MetodoPago::where('esta_activo', true)->get();

        return view('checkout', compact('carritoDTO', 'totales', 'metodosPago'));
    }

    public function process(ProcesarCheckoutRequest $request)
    {
        try {
            $tokenSesion = Session::get('carrito_token');

            // El Servicio hace todo el trabajo sucio (DB, Stock, Validación compleja)
            $pedido = $this->checkoutService->procesarPedido(
                $request->validated(), // Pasamos solo datos validados y seguros
                $tokenSesion,
                Auth::id(),
                $request->codigo_cupon
            );

            // Éxito: Redirigir a la página de confirmación
            return redirect()->route('checkout.success', ['orden' => $pedido->numero_pedido]);
        } catch (Exception $e) {
            // Error de Negocio (Stock agotado, etc.)
            return back()->with('error', 'Error al procesar: ' . $e->getMessage())->withInput();
        }
    }

    public function success($orden)
    {
        // Usamos el repositorio (o Eloquent directo para lectura simple)
        $pedido = \App\Models\Pedido::with(['detalles', 'usuario'])
            ->where('numero_pedido', $orden)
            ->firstOrFail();

        return view('confirmacion', compact('pedido'));
    }
}
