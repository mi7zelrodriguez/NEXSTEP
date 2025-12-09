<div class="cart-backdrop" id="cartBackdrop">
    <div class="cart-drawer" id="cartDrawer">
        <div class="cart-header">
            <h2 class="cart-title">TU PEDIDO</h2>
            <button class="close-cart" id="closeCartBtn" type="button">✕</button>
        </div>

        <div class="cart-items" id="cartItemsContainer">
            @if(isset($carritoDTO) && count($carritoDTO->items) > 0)
                @include('partials.cart-items', ['carrito' => $carritoDTO])
            @else
                <div class="cart-empty">
                    <div class="empty-icon">🛒</div>
                    <p>Tu carrito está vacío</p>
                    <a href="{{ route('catalogo') }}" class="btn-empty-cart">Ir a comprar</a>
                </div>
            @endif
        </div>

        <div class="cart-footer" id="cartFooter" @if(isset($carritoDTO) && count($carritoDTO->items) > 0) @else style="display: none;" @endif>
            <div class="cart-total">
                <span>Subtotal Estimado</span>
                <span class="cart-total-price" id="cartTotalText">
                    $ {{ isset($carritoDTO) ? number_format($carritoDTO->totalGeneral, 2) : '0.00' }}
                </span>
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