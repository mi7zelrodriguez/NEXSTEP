@extends('cliente.layout')

@section('client-content')
    <div class="account-header">
        <h1 class="section-headline">Hola, {{ Auth::user()->nombre }}</h1>
    </div>

    <div class="dashboard-grid">
        <div class="info-card">
            <div class="info-label">Pedidos Totales</div>
            <div class="info-value">{{ $usuario->pedidos->count() }}</div>
        </div>
        <div class="info-card">
            <div class="info-label">Miembro Desde</div>
            <div class="info-value">{{ $usuario->created_at->format('Y') }}</div>
        </div>
    </div>

    <h2 style="margin-bottom: 20px;">Últimos Pedidos</h2>
    @if($ultimosPedidos->count() > 0)
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Orden</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($ultimosPedidos as $pedido)
                <tr>
                    <td><strong>{{ $pedido->numero_pedido }}</strong></td>
                    <td>{{ $pedido->created_at->format('d/m/Y') }}</td>
                    <td>
                        <span class="status-pill status-{{ $pedido->estado }}">
                            {{ ucfirst($pedido->estado) }}
                        </span>
                    </td>
                    <td>$ {{ number_format($pedido->gran_total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('cliente.pedidos') }}" style="display:inline-block; margin-top:20px; text-decoration:underline;">Ver todos</a>
    @else
        <p>No tienes pedidos recientes.</p>
        <a href="{{ route('catalogo') }}" class="btn-black" style="margin-top:10px;">Ir a comprar</a>
    @endif
@endsection