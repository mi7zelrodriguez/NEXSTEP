@if(isset($carrito) && $carrito->totalItems > 0)
    @foreach($carrito->items as $item)
        <div class="cart-item">
            <img src="{{ $item->imagenUrl }}" class="cart-item-img" alt="{{ $item->nombreProducto }}">
            
            <div class="cart-item-details">
                <div class="cart-item-name">{{ $item->nombreProducto }}</div>
                
                <div style="font-size: 12px; color: #666; margin-bottom: 4px;">
                    Talla: {{ $item->talla }} 
                    @if($item->color) | {{ $item->color }} @endif
                </div>

                <div class="cart-item-price">
                    ${{ number_format($item->precioUnitario, 2) }} x {{ $item->cantidad }}
                </div>

                <button type="button" class="cart-remove-btn" data-id="{{ $item->varianteId }}">
                    ELIMINAR
                </button>
            </div>
        </div>
    @endforeach
@else
    <div class="cart-empty">
        <div class="empty-icon">🛒</div>
        <p>Tu carrito está vacío</p>
        <a href="{{ route('catalogo') }}" class="btn-empty-cart" onclick="document.getElementById('closeCartBtn').click()">
            Ir a comprar
        </a>
    </div>
@endif