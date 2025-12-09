<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CarritoService;
use App\Http\Requests\AgregarItemRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class CartController extends Controller
{
    protected $carritoService;

    // Inyección de Dependencias: Laravel nos da la instancia del servicio automáticamente
    public function __construct(CarritoService $carritoService)
    {
        $this->carritoService = $carritoService;
    }

    public function add(AgregarItemRequest $request)
    {
        try {
            // El controlador solo delega. No sabe de stock, ni de sesiones.
            $this->carritoService->agregarItem(
                $request->variante_id,
                $request->cantidad,
                Auth::id()
            );

            // Obtenemos el estado actual para refrescar la UI (AJAX)
            $carritoDTO = $this->carritoService->obtenerCarritoActual(Auth::id());

            return response()->json([
                'success'    => true,
                'message'    => 'Producto añadido correctamente',
                'totalItems' => $carritoDTO->totalItems,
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

            return response()->json([
                'success'    => true,
                'message'    => 'Item eliminado',
                'totalItems' => $carritoDTO->totalItems,
                'html'       => view('partials.cart-items', ['carrito' => $carritoDTO])->render()
            ]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar el item'], 500);
        }
    }

    public function clear()
    {
        $this->carritoService->vaciarCarrito(Auth::id());
        return redirect()->back()->with('success', 'Carrito vaciado');
    }
}