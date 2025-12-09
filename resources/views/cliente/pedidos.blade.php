@extends('cliente.layout')

@section('client-content')
    <div class="account-header">
        <h1 class="section-headline">Historial de Pedidos</h1>
    </div>

    @if($pedidos->count() > 0)
        <div class="orders-stack">
            @foreach($pedidos as $pedido)
                <div class="order-card-client">
                    <div class="order-header-client">
                        <div class="order-meta-group">
                            <span class="order-id">#{{ $pedido->numero_pedido }}</span>
                            <span class="order-date">{{ $pedido->created_at->format('d/m/Y') }}</span>
                        </div>
                        
                        <div class="order-status-group">
                            <span class="status-pill status-{{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span>
                            <span class="order-total">$ {{ number_format($pedido->gran_total, 2) }}</span>
                        </div>
                    </div>

                    <div class="order-items-preview">
                        @foreach($pedido->detalles as $detalle)
                            <div class="preview-item">
                                <div style="display:flex; flex-direction:column; justify-content:center; align-items:center; width: 70px; height: 70px; background:#f4f4f4; border-radius:8px; font-size:10px; text-align:center; padding:5px;">
                                    <span>{{ Str::limit($detalle->snapshot_nombre_producto, 10) }}</span>
                                </div>
                                <span class="qty-badge">x{{ $detalle->cantidad }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 60px 20px; background: #f9f9f9; border-radius: 12px;">
            <div style="font-size: 40px; margin-bottom: 20px; opacity: 0.5;">📦</div>
            <h3 style="margin-bottom: 10px;">Aún no tienes pedidos</h3>
            <p style="color: #666; margin-bottom: 20px;">Explora nuestra colección y estrena zapatillas nuevas.</p>
            <a href="{{ route('catalogo') }}" class="btn-black">Ir a la Tienda</a>
        </div>
    @endif
@endsection