@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-checkout.css') }}">
@endpush

@section('content')
<div class="checkout-container">
    <div class="checkout-wrapper">

        <div class="checkout-left">
            <div class="checkout-step">
                <div class="step-badge">1</div>
                <div class="step-content">
                    <h2 class="step-title">Información de Envío</h2>
                    <p class="step-subtitle">¿A dónde enviamos tu pedido?</p>
                </div>
            </div>

            <form id="checkout-form" action="{{ route('checkout.process') }}" method="POST" class="checkout-form">
                @csrf @if ($errors->any())
                    <div style="background-color: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nombre Completo *</label>
                        <input type="text" name="nombre" class="form-input" required placeholder="Ej. Juan Pérez López" value="{{ old('nombre') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Dirección Completa *</label>
                        <input type="text" name="direccion" class="form-input" required placeholder="Calle, Número, Departamento" value="{{ old('direccion') }}">
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Ciudad *</label>
                        <input type="text" name="ciudad" class="form-input" required placeholder="Ej. Lima" value="{{ old('ciudad') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Código Postal</label>
                        <input type="text" name="codigo_postal" class="form-input" placeholder="15001" value="{{ old('codigo_postal') }}">
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Teléfono *</label>
                        <input type="tel" name="telefono" class="form-input" required placeholder="+51 999 999 999" value="{{ old('telefono') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-input" required placeholder="tu@email.com" value="{{ old('email') }}">
                    </div>
                </div>

                <div class="checkout-step" style="margin-top: 50px;">
                    <div class="step-badge">2</div>
                    <div class="step-content">
                        <h2 class="step-title">Método de Pago</h2>
                        <p class="step-subtitle">Selecciona cómo deseas pagar</p>
                    </div>
                </div>

                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="pago_id" value="1" checked class="payment-radio">
                        <div class="payment-card">
                            <div class="payment-icon">💳</div>
                            <div class="payment-details">
                                <div class="payment-name">Tarjeta de Crédito / Débito</div>
                                <div class="payment-desc">Visa, Mastercard, American Express</div>
                            </div>
                            <div class="payment-check">✓</div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="pago_id" value="2" class="payment-radio">
                        <div class="payment-card">
                            <div class="payment-icon">🅿️</div>
                            <div class="payment-details">
                                <div class="payment-name">PayPal</div>
                                <div class="payment-desc">Pago seguro con tu cuenta PayPal</div>
                            </div>
                            <div class="payment-check">✓</div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="pago_id" value="3" class="payment-radio">
                        <div class="payment-card">
                            <div class="payment-icon">🏦</div>
                            <div class="payment-details">
                                <div class="payment-name">Transferencia Bancaria</div>
                                <div class="payment-desc">Recibe los datos tras confirmar</div>
                            </div>
                            <div class="payment-check">✓</div>
                        </div>
                    </label>
                </div>

                <button type="submit" class="btn-checkout-submit">
                    <span class="btn-text">Confirmar y Pagar</span>
                    <span class="btn-icon">→</span>
                </button>
                
                <div class="checkout-security">
                    🔒 Tu información está protegida con encriptación SSL de 256 bits
                </div>
            </form>
        </div>

        <div class="checkout-right">
            <div class="order-summary-card">
                <h2 class="summary-title">Resumen del Pedido</h2>
                <div class="summary-items">
                    @if(count($cart) > 0)
                        @foreach($cart as $item)
                            <div class="summary-item">
                                <div class="summary-item-info">
                                    <div class="summary-item-name">{{ $item['nombre'] }}</div>
                                    <div class="summary-item-qty">
                                        Cant: {{ $item['cantidad'] }} 
                                        @if(isset($item['talla']) && $item['talla'] != 'N/A') | Talla: {{ $item['talla'] }} @endif
                                    </div>
                                </div>
                                <div class="summary-item-price">
                                    $ {{ number_format($item['precio'] * $item['cantidad'], 2) }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="summary-empty">
                            <p>Tu carrito está vacío</p>
                            <a href="{{ route('catalogo') }}" class="btn-black">Ir a comprar</a>
                        </div>
                    @endif
                </div>

                @if(count($cart) > 0)
                    <div class="summary-breakdown">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>$ {{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Envío</span>
                            @if($envio == 0)
                                <span class="free-badge">GRATIS</span>
                            @else
                                <span>$ {{ number_format($envio, 2) }}</span>
                            @endif
                        </div>
                        <div class="summary-row summary-row-total">
                            <span>Total a Pagar</span>
                            <span class="total-amount">$ {{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                @endif
            </div>
            
            <div class="trust-badges">
                <div class="trust-item"><div class="trust-icon">🔒</div><div class="trust-text">Pago Seguro</div></div>
                <div class="trust-item"><div class="trust-icon">🚚</div><div class="trust-text">Envío Rápido</div></div>
                <div class="trust-item"><div class="trust-icon">↩️</div><div class="trust-text">Devolución Fácil</div></div>
            </div>
        </div>
    </div>
</div>
@endsection