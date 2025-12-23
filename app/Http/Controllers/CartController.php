<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\AgregarItemRequest;
use App\Services\CarritoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class CartController extends Controller
{
    protected $carritoService;

    public function __construct(CarritoService $carritoService)
    {
        $this->carritoService = $carritoService;
    }

    public function add(AgregarItemRequest $request)
    {
        try {
            $this->carritoService->agregarItem(
                $request->variante_id,
                $request->cantidad,
                Auth::id()
            );

            $carritoDTO = $this->carritoService->obtenerCarritoActual(Auth::id());
            $precioFormateado = number_format($carritoDTO->totalGeneral, 2);

            return response()->json([
                'success'    => true,
                'message'    => 'Producto añadido correctamente',
                'totalItems' => $carritoDTO->totalItems,
                // CORRECCIÓN: Enviamos totalPrice para JS
                'totalPrice' => $precioFormateado,
                'cartTotal'  => $precioFormateado,
                'html'       => view('partials.cart-items', ['carrito' => $carritoDTO])->render()
            ]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function remove(Request $request)
    {
        try {
            $this->carritoService->removerItem($request->id, Auth::id());
            $carritoDTO = $this->carritoService->obtenerCarritoActual(Auth::id());
            $precioFormateado = number_format($carritoDTO->totalGeneral, 2);

            return response()->json([
                'success'    => true,
                'message'    => 'Item eliminado',
                'totalItems' => $carritoDTO->totalItems,
                // CORRECCIÓN: Enviamos totalPrice para JS
                'totalPrice' => $precioFormateado,
                'cartTotal'  => $precioFormateado,
                'html'       => view('partials.cart-items', ['carrito' => $carritoDTO])->render()
            ]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar el item'], 500);
        }
    }

    public function clear()
    {
        try {
            $this->carritoService->vaciarCarrito(Auth::id());
            return response()->json(['success' => true, 'message' => 'Carrito vaciado']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al vaciar carrito'], 500);
        }
    }
}
