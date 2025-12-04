<div class="cart-backdrop" id="cartBackdrop">
    <div class="cart-drawer" id="cartDrawer">
        <div class="cart-header">
            <h2 class="cart-title">TU PEDIDO</h2>
            <button class="close-cart" id="closeCartBtn" type="button">✕</button>
        </div>

        <div class="cart-items" id="cartItemsContainer">
            @include('partials.cart-items')
        </div>

        @php
            $totalDrawer = 0;
            if(session('cart')) {
                foreach(session('cart') as $item) {
                    $totalDrawer += $item['precio'] * $item['cantidad'];
                }
            }
        @endphp

        @if(session('cart') && count(session('cart')) > 0)
            <div class="cart-footer" id="cartFooter" style="display: block;">
        @else
            <div class="cart-footer" id="cartFooter" style="display: none;">
        @endif
            <div class="cart-total">
                <span>Subtotal Estimado</span>
                <span class="cart-total-price" id="cartTotalText">${{ number_format($totalDrawer, 2) }}</span>
            </div>
            <a href="{{ route('checkout') }}" class="btn-checkout">
                <span>PROCESAR PAGO</span>
                <span class="checkout-arrow">→</span>
            </a>
            <div class="cart-footer-note">
                <small>🔒 Pago 100% seguro</small>
            </div>
        </div>
    </div>
</div>