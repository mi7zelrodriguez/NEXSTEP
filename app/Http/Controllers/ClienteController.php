<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Venta;
use App\Models\Wishlist;

class ClienteController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        // Últimos 3 pedidos
        $ultimosPedidos = Venta::where('user_id', $user->id)
                                ->latest()
                                ->take(3)
                                ->get();

        return view('cliente.dashboard', compact('user', 'ultimosPedidos'));
    }

    public function pedidos()
    {
        $pedidos = Venta::where('user_id', Auth::id())
                        ->latest()
                        ->paginate(10);
                        
        return view('cliente.pedidos', compact('pedidos'));
    }

    public function wishlist()
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
                            ->with('producto')
                            ->get();
                            
        return view('cliente.wishlist', compact('wishlist'));
    }

    public function toggleWishlist(Request $request)
    {
        $productoId = $request->id;
        $userId = Auth::id();

        $exists = Wishlist::where('user_id', $userId)->where('producto_id', $productoId)->first();

        if ($exists) {
            $exists->delete();
            $status = 'removed';
            $msg = 'Eliminado de favoritos';
        } else {
            Wishlist::create(['user_id' => $userId, 'producto_id' => $productoId]);
            $status = 'added';
            $msg = 'Guardado en favoritos';
        }

        return response()->json(['status' => $status, 'message' => $msg]);
    }
}