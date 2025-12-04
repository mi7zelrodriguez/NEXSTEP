<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use Illuminate\Http\Request;

class VentaAdminController extends Controller
{
    public function index()
    {
        // Traemos ventas con relaciones para no hacer N+1 queries
        $ventas = Venta::with(['metodoPago'])->latest()->paginate(15);
        return view('admin.ventas.index', compact('ventas'));
    }

    public function show($id)
    {
        $venta = Venta::with(['detalles.producto', 'metodoPago'])->findOrFail($id);
        return view('admin.ventas.show', compact('venta'));
    }

    public function update(Request $request, $id)
    {
        $venta = Venta::findOrFail($id);
        
        // Validación simple del estado
        $request->validate([
            'estado' => 'required|in:pendiente,pagado,enviado,cancelado'
        ]);

        $venta->update(['estado' => $request->estado]);

        return back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
}