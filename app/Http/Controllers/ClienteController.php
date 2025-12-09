<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\PedidoRepositoryInterface;
use App\Models\ListaDeseo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    protected $pedidoRepo;

    public function __construct(PedidoRepositoryInterface $pedidoRepo)
    {
        $this->pedidoRepo = $pedidoRepo;
    }

    public function dashboard()
    {
        $usuario = Auth::user();
        // Usamos el repo para traer los últimos 3
        $ultimosPedidos = $this->pedidoRepo->obtenerPorUsuario($usuario->id)->take(3);
        
        return view('cliente.dashboard', compact('usuario', 'ultimosPedidos'));
    }

    public function pedidos()
    {
        $pedidos = $this->pedidoRepo->obtenerPorUsuario(Auth::id()); // Debería paginar en el repo idealmente
        return view('cliente.pedidos', compact('pedidos'));
    }

    public function wishlist()
    {
        $wishlist = ListaDeseo::where('usuario_id', Auth::id())
                            ->with('producto.imagenes') // Cargar imágenes para la vista
                            ->get();
        return view('cliente.wishlist', compact('wishlist'));
    }

    public function toggleWishlist(Request $request)
    {
        $productoId = $request->id;
        $usuarioId = Auth::id();

        $item = ListaDeseo::where('usuario_id', $usuarioId)->where('producto_id', $productoId)->first();

        if ($item) {
            $item->delete();
            $status = 'removed';
            $msg = 'Eliminado de favoritos';
        } else {
            ListaDeseo::create(['usuario_id' => $usuarioId, 'producto_id' => $productoId]);
            $status = 'added';
            $msg = 'Guardado en favoritos';
        }

        return response()->json(['status' => $status, 'message' => $msg]);
    }
}