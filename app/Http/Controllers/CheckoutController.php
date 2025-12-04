<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use App\Models\DetalleVenta;
use App\Models\MetodoPago;
use App\Models\Producto;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart');
        if(!$cart || count($cart) == 0) {
            return redirect()->route('catalogo')->with('error', 'Tu carrito está vacío');
        }

        // Calculamos totales para mostrarlos en la vista
        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['precio'] * $item['cantidad'];
        }
        
        $envio = $subtotal >= 100 ? 0 : 10;
        $total = $subtotal + $envio;

        return view('checkout', compact('cart', 'subtotal', 'envio', 'total'));
    }

    public function process(Request $request)
    {
        // 1. Validación de datos
        $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email',
            'telefono' => 'required',
            'direccion' => 'required',
            'ciudad' => 'required',
            'pago_id' => 'required|exists:metodos_pago,id'
        ]);

        $cart = session()->get('cart');
        if(!$cart) return redirect()->route('home');

        // Calcular totales
        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['precio'] * $item['cantidad'];
        }
        $envio = $subtotal >= 100 ? 0 : 10;
        $total = $subtotal + $envio;

        try {
            DB::beginTransaction();

            // 2. Crear Venta (Cabecera)
            $venta = Venta::create([
                'numero_pedido' => 'NXT-' . date('Y') . '-' . Str::upper(Str::random(6)),
                'user_id' => Auth::id(),
                'cliente_nombre' => $request->nombre,
                'cliente_email' => $request->email,
                'cliente_telefono' => $request->telefono,
                'cliente_direccion' => $request->direccion,
                'cliente_ciudad' => $request->ciudad,
                'cliente_codigo_postal' => $request->codigo_postal,
                'metodo_pago_id' => $request->pago_id,
                'subtotal' => $subtotal,
                'envio' => $envio,
                'total' => $total,
                'estado' => 'pendiente'
            ]);

            // 3. Crear Detalles y Actualizar Stock
            foreach($cart as $item) {
                DetalleVenta::create([
                    'venta_id' => $venta->id,
                    'producto_id' => $item['id'],
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'talla' => $item['talla']
                ]);

                // Descontar Stock
                $prod = Producto::find($item['id']);
                if($prod) {
                    $prod->decrement('stock', $item['cantidad']);
                }
            }

            DB::commit();

            // Vaciar carrito
            session()->forget('cart');
            session()->forget('cart_count');

            return redirect()->route('checkout.success', ['orden' => $venta->numero_pedido]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar el pedido: ' . $e->getMessage());
        }
    }

    public function success($orden)
    {
        $venta = Venta::where('numero_pedido', $orden)->with('detalles.producto')->firstOrFail();
        return view('confirmacion', compact('venta'));
    }
}