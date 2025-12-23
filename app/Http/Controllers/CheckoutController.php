<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CarritoService;
use App\Services\CalculadoraPreciosService;
use App\Services\CheckoutService;
use App\Http\Requests\ProcesarCheckoutRequest;
use App\Models\MetodoPago;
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
        $carritoDTO = $this->carritoService->obtenerCarritoActual(Auth::id());

        if (count($carritoDTO->items) === 0) {
            return redirect()->route('catalogo')->with('error', 'Tu carrito está vacío');
        }

        // 2. Obtener el MODELO real para la calculadora
        $query = \App\Models\Carrito::query();

        if (Auth::check()) {
            $query->where('usuario_id', Auth::id());
        } else {
            $token = Session::get('carrito_token');
            $query->where('token_sesion', $token);
        }

        // CORRECCIÓN CRÍTICA AQUÍ:
        // 1. Usamos 'with' para cargar los productos y sus precios (evita que la calculadora lea 0)
        // 2. Usamos 'latest()->first()' para asegurar que traemos el carrito ACTIVO, no uno viejo.
        $carritoModelo = $query->with(['items.variante.producto'])->latest()->first();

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

            // El Servicio hace todo el trabajo sucio
            $pedido = $this->checkoutService->procesarPedido(
                $request->validated(),
                $tokenSesion,
                Auth::id(),
                $request->codigo_cupon
            );

            return redirect()->route('checkout.success', ['orden' => $pedido->numero_pedido]);
        } catch (Exception $e) {
            return back()->with('error', 'Error al procesar: ' . $e->getMessage())->withInput();
        }
    }

    public function success($orden)
    {
        $pedido = \App\Models\Pedido::with(['detalles', 'usuario'])
            ->where('numero_pedido', $orden)
            ->firstOrFail();

        return view('confirmacion', compact('pedido'));
    }
}
