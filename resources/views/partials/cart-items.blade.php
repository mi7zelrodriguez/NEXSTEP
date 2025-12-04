@if(session('cart') && count(session('cart')) > 0)
    @foreach(session('cart') as $id => $details)
        @php
            $imgSrc = \Illuminate\Support\Str::startsWith($details['imagen'], 'http') 
                        ? $details['imagen'] 
                        : asset('img/' . $details['imagen']);
        @endphp
        
        <div class="cart-item">
            <img src="{{ $imgSrc }}" class="cart-item-img" alt="{{ $details['nombre'] }}">
            <div class="cart-item-details">
                <div class="cart-item-name">{{ $details['nombre'] }}</div>
                <div class="cart-item-price">
                    ${{ number_format($details['precio'], 2) }} x {{ $details['cantidad'] }}
                </div>
                <button type="button" class="cart-remove-btn" data-id="{{ $id }}">ELIMINAR</button>
            </div>
        </div>
    @endforeach
@else
    <div class="cart-empty">
        <div class="empty-icon">🛒</div>
        <p>Tu carrito está vacío</p>
        <a href="{{ route('catalogo') }}" class="btn-empty-cart">Ir a comprar</a>
    </div>
@endif