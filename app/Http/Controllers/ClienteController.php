<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\PedidoRepositoryInterface;
use App\Models\ListaDeseo;
use App\Models\Pedido; // Agregado para el método show
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Importante para usar authorize

class ClienteController extends Controller
{
    use AuthorizesRequests; // Habilita el uso de $this->authorize

    protected $pedidoRepo;

    public function __construct(PedidoRepositoryInterface $pedidoRepo)
    {
        $this->pedidoRepo = $pedidoRepo;
    }

    public function dashboard()
    {
        $usuario = Auth::user();
        $ultimosPedidos = $this->pedidoRepo->obtenerPorUsuario($usuario->id)->take(3);

        return view('cliente.dashboard', compact('usuario', 'ultimosPedidos'));
    }

    public function pedidos()
    {
        // Esto ya es seguro porque filtras por Auth::id() desde el repo
        $pedidos = $this->pedidoRepo->obtenerPorUsuario(Auth::id());
        return view('cliente.pedidos', compact('pedidos'));
    }

    // --- NUEVO MÉTODO SEGURO AGREGADO ---
    // Este método permite ver el detalle de UN pedido específico.
    // Aquí es donde aplicamos la seguridad para que nadie vea pedidos ajenos.
    public function show($id)
    {
        // 1. Buscamos el pedido (usando Eloquent directo o tu repo si tiene método find)
        $pedido = Pedido::with('detalles')->findOrFail($id);

        // 2. CAPA DE SEGURIDAD (Policy)
        // Esto verifica automáticamente la regla que creamos en PedidoPolicy.
        // Si el pedido no es del usuario, Laravel lanza un error 403 automáticamente.
        $this->authorize('view', $pedido);

        // 3. Si pasa la seguridad, mostramos la vista
        return view('cliente.pedidos.show', compact('pedido'));
    }
    // -------------------------------------

    public function wishlist()
    {
        $wishlist = ListaDeseo::where('usuario_id', Auth::id())
                            ->with('producto.imagenes')
                            ->get();
        return view('cliente.wishlist', compact('wishlist'));
    }

    public function toggleWishlist(Request $request)
    {

        // 1. VALIDACIÓN DE SEGURIDAD (Capa Extra)
        // Evita errores SQL si mandan IDs falsos o texto basura.
        $request->validate([
            'id' => 'required|integer|exists:productos,id'
        ]);

        $productoId = $request->id;
        $usuarioId = Auth::id();

        // Esto también es seguro porque buscas usando 'usuario_id' => Auth::id()
        // Si alguien manda un ID ajeno, simplemente no encontrará el registro para borrarlo.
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
