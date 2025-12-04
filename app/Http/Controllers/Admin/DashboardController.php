<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Métricas para los cuadros de resumen
        $totalVentas = Venta::sum('total');
        $pedidosPendientes = Venta::where('estado', 'pendiente')->count();
        $stockCritico = Producto::where('stock', '<', 10)->count();
        
        // Últimos 5 pedidos
        $ultimosPedidos = Venta::latest()->take(5)->with('metodoPago')->get();

        return view('admin.dashboard', compact('totalVentas', 'pedidosPendientes', 'stockCritico', 'ultimosPedidos'));
    }
}