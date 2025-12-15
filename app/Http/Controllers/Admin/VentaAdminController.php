<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\PedidoRepositoryInterface;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VentaAdminController extends Controller
{
    protected $pedidoRepo;

    public function __construct(PedidoRepositoryInterface $pedidoRepo)
    {
        $this->pedidoRepo = $pedidoRepo;
    }

    public function index()
    {
        $ventas = Pedido::with(['usuario', 'detalles'])->latest()->paginate(15);
        return view('admin.ventas.index', compact('ventas'));
    }

    public function show($id)
    {
        $venta = Pedido::with(['detalles.variante.producto', 'usuario'])->findOrFail($id);
        return view('admin.ventas.show', compact('venta'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,pagado,enviado,cancelado'
        ]);

        $pedido = Pedido::findOrFail($id);

        /** @var \App\Models\Usuario $user */
        $user = Auth::user();
        
        // Usamos el repositorio para asegurar que se guarde el historial
        $this->pedidoRepo->actualizarEstado(
            $pedido,
            $request->estado,
            "Cambio manual por administrador: " . $user->nombre
        );

        return back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
}
