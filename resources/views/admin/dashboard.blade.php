@extends('layouts.admin')

@section('content')
<div class="admin-header">
    <h1 class="page-title">Panel de Control</h1>
    <div style="color: #666;">Hola, {{ Auth::user()->nombre }}</div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Ingresos Totales (Pagados)</div>
        <div class="stat-value">$ {{ number_format($totalVentas, 2) }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pedidos Pendientes</div>
        <div class="stat-value" style="color: #f59e0b;">{{ $pedidosPendientes }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Variantes Stock Bajo</div>
        <div class="stat-value" style="color: #ef4444;">{{ $stockCritico }}</div>
    </div>
</div>

<h2 class="page-title" style="font-size: 20px; margin-bottom: 20px;">Últimos Pedidos</h2>
<div class="card-table">
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ultimosPedidos as $pedido)
                <tr>
                    <td><strong>{{ $pedido->numero_pedido }}</strong></td>
                    <td>{{ $pedido->usuario->nombre ?? 'Invitado' }}</td>
                    <td>$ {{ number_format($pedido->gran_total, 2) }}</td>
                    <td>
                        <span class="badge {{ $pedido->estado == 'pendiente' ? 'bg-warning' : 'bg-success' }}">
                            {{ ucfirst($pedido->estado) }}
                        </span>
                    </td>
                    <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection