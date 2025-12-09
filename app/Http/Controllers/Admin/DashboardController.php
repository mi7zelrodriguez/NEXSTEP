<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\VarianteProducto;

class DashboardController extends Controller
{
    public function index()
    {
        // Métricas rápidas
        $totalVentas = Pedido::where('estado_pago', 'pagado')->sum('gran_total');
        $pedidosPendientes = Pedido::where('estado', 'pendiente')->count();
        
        // Stock crítico usando la tabla de variantes
        $stockCritico = VarianteProducto::where('stock_cantidad', '<', 5)->count();
        
        $ultimosPedidos = Pedido::with('usuario')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalVentas', 'pedidosPendientes', 'stockCritico', 'ultimosPedidos'));
    }
}