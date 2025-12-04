<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $producto = Producto::findOrFail($request->id_producto);
        $talla = $request->input('talla', 'N/A');
        
        $cart = session()->get('cart', []);
        $cartItemId = $producto->id . '-' . $talla;

        if(isset($cart[$cartItemId])) {
            $cart[$cartItemId]['cantidad']++;
        } else {
            $cart[$cartItemId] = [
                "id" => $producto->id,
                "nombre" => $producto->nombre,
                "cantidad" => $request->input('cantidad', 1),
                "precio" => $producto->precio,
                "imagen" => $producto->imagen,
                "talla" => $talla
            ];
        }

        session()->put('cart', $cart);
        $this->updateCartCount();

        // RETORNAR JSON PARA AJAX
        return response()->json([
            'success' => true,
            'message' => 'Producto añadido',
            'html' => view('partials.cart-items')->render(), // Renderizamos el parcial
            'totalItems' => session('cart_count'),
            'totalPrice' => '$' . number_format($this->getCartTotal(), 2),
            'hasItems' => true
        ]);
    }

    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
                $this->updateCartCount();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Producto eliminado',
            'html' => view('partials.cart-items')->render(),
            'totalItems' => session('cart_count'),
            'totalPrice' => '$' . number_format($this->getCartTotal(), 2),
            'hasItems' => session('cart_count') > 0
        ]);
    }

    // Helper para actualizar contador
    private function updateCartCount()
    {
        $cart = session()->get('cart', []);
        $count = 0;
        foreach($cart as $item) {
            $count += $item['cantidad'];
        }
        session()->put('cart_count', $count);
    }

    // Helper para calcular total
    private function getCartTotal()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }
        return $total;
    }
    
    public function clear() {
        session()->forget('cart');
        session()->forget('cart_count');
        return redirect()->route('catalogo');
    }
}