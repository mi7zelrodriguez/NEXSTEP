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
                            <span class="order-total">$ {{ number_format($pedido->total, 2) }}</span>
                        </div>
                    </div>

                    <div class="order-items-preview">
                        @foreach($pedido->detalles as $detalle)
                            <div class="preview-item">
                                <img src="{{ Str::startsWith($detalle->producto->imagen, 'http') ? $detalle->producto->imagen : asset('img/'.$detalle->producto->imagen) }}" 
                                     alt="{{ $detalle->producto->nombre }}" 
                                     title="{{ $detalle->producto->nombre }} (x{{ $detalle->cantidad }})">
                                <span class="qty-badge">x{{ $detalle->cantidad }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 30px;">
            {{ $pedidos->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 60px 20px; background: #f9f9f9; border-radius: 12px;">
            <div style="font-size: 40px; margin-bottom: 20px; opacity: 0.5;">📦</div>
            <h3 style="margin-bottom: 10px;">Aún no tienes pedidos</h3>
            <p style="color: #666; margin-bottom: 20px;">Explora nuestra colección y estrena zapatillas nuevas.</p>
            <a href="{{ route('catalogo') }}" class="btn-black">Ir a la Tienda</a>
        </div>
    @endif

    <style>
        /* CSS Específico embebido para esta vista */
        .orders-stack { display: flex; flex-direction: column; gap: 20px; }
        
        .order-card-client {
            border: 1px solid #eee; border-radius: 12px; overflow: hidden;
            transition: box-shadow 0.3s ease; background: white;
        }
        .order-card-client:hover { box-shadow: 0 10px 30px rgba(0,0,0,0.05); }

        .order-header-client {
            padding: 20px; background: #f9fafb; border-bottom: 1px solid #eee;
            display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;
        }

        .order-id { font-weight: 900; font-size: 1.1rem; margin-right: 10px; }
        .order-date { color: #666; font-size: 0.9rem; }
        .order-total { font-weight: 800; font-size: 1.1rem; margin-left: 15px; }

        .order-items-preview {
            padding: 20px; display: flex; gap: 15px; overflow-x: auto;
        }
        
        .preview-item { position: relative; width: 70px; height: 70px; flex-shrink: 0; }
        .preview-item img {
            width: 100%; height: 100%; object-fit: cover; border-radius: 8px; border: 1px solid #eee;
        }
        .qty-badge {
            position: absolute; bottom: -5px; right: -5px; background: #000; color: white;
            font-size: 10px; padding: 2px 6px; border-radius: 10px; font-weight: 700;
        }
    </style>
@endsection