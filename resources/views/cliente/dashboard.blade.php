@extends('cliente.layout')

@section('client-content')
    <div class="account-header">
        <h1 class="section-headline">Tu Panel</h1>
    </div>

    <div class="dashboard-grid">
        <div class="info-card">
            <div class="info-label">Pedidos Totales</div>
            <div class="info-value">{{ Auth::user()->ventas ? Auth::user()->ventas->count() : 0 }}</div>
        </div>
        <div class="info-card">
            <div class="info-label">Miembro Desde</div>
            <div class="info-value" style="font-size: 1.2rem;">{{ Auth::user()->created_at->format('Y') }}</div>
        </div>
        <div class="info-card">
            <div class="info-label">Nivel</div>
            <div class="info-value" style="font-size: 1.2rem;">NX-MEMBER</div>
        </div>
    </div>

    <h2 style="margin-bottom: 20px;">Pedidos Recientes</h2>
    @if(isset($ultimosPedidos) && $ultimosPedidos->count() > 0)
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
                    <td><span class="status-pill status-{{ $pedido->estado }}">{{ $pedido->estado }}</span></td>
                    <td>$ {{ number_format($pedido->total, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('cliente.pedidos') }}" style="display:inline-block; margin-top:15px; color:#000; font-weight:700; text-decoration:underline;">Ver todos los pedidos →</a>
    @else
        <p>Aún no has realizado ningún pedido.</p>
        <a href="{{ route('catalogo') }}" class="btn-black" style="margin-top: 10px;">Ir a la tienda</a>
    @endif
@endsection