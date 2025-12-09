@extends('layouts.app')

@push('styles')
    {{-- <link rel="stylesheet" href="{{ asset('css/styles-checkout.css') }}"> --}}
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
                @csrf

                @if ($errors->any())
                    <div style="background-color: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                        <ul style="list-style: inside;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nombre Completo *</label>
                        <input type="text" 
                               name="cliente_nombre" 
                               class="form-input" 
                               required 
                               placeholder="Ej. Juan Pérez" 
                               value="{{ old('cliente_nombre', Auth::user()?->nombre) }}">
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email" 
                               name="cliente_email" 
                               class="form-input" 
                               required 
                               placeholder="tu@email.com" 
                               value="{{ old('cliente_email', Auth::user()?->email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Teléfono *</label>
                        <input type="tel" 
                               name="cliente_telefono" 
                               class="form-input" 
                               required 
                               placeholder="+51 999 999 999" 
                               value="{{ old('cliente_telefono', Auth::user()?->telefono) }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Dirección Completa *</label>
                        <input type="text" 
                               name="cliente_direccion" 
                               class="form-input" 
                               required 
                               placeholder="Calle, Número, Dpto/Int" 
                               value="{{ old('cliente_direccion') }}">
                    </div>
                </div>

                <div class="form-row form-row-2">
                    <div class="form-group">
                        <label class="form-label">Ciudad *</label>
                        <input type="text" 
                               name="cliente_ciudad" 
                               class="form-input" 
                               required 
                               placeholder="Ej. Lima" 
                               value="{{ old('cliente_ciudad') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Código Postal *</label>
                        <input type="text" 
                               name="cliente_codigo_postal" 
                               class="form-input" 
                               required
                               placeholder="15001" 
                               value="{{ old('cliente_codigo_postal') }}">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label class="form-label">Notas del Pedido (Opcional)</label>
                    <textarea name="notas" class="form-input" rows="2" placeholder="Referencia de entrega, etc.">{{ old('notas') }}</textarea>
                </div>

                <div class="checkout-step" style="margin-top: 50px;">
                    <div class="step-badge">2</div>
                    <div class="step-content">
                        <h2 class="step-title">Método de Pago</h2>
                        <p class="step-subtitle">Selecciona cómo deseas pagar</p>
                    </div>
                </div>

                <div class="payment-methods">
                    @foreach($metodosPago as $metodo)
                    <label class="payment-option">
                        <input type="radio" 
                               name="metodo_pago_id" 
                               value="{{ $metodo->id }}" 
                               class="payment-radio" 
                               {{ $loop->first ? 'checked' : '' }}
                               required>
                        
                        <div class="payment-card">
                            <div class="payment-icon">
                                @if(Str::contains(strtolower($metodo->nombre), 'tarjeta')) 💳 
                                @elseif(Str::contains(strtolower($metodo->nombre), 'paypal')) 🅿️ 
                                @else 🏦 @endif
                            </div>
                            <div class="payment-details">
                                <div class="payment-name">{{ $metodo->nombre }}</div>
                                <div class="payment-desc">{{ $metodo->instrucciones ?? 'Procesamiento seguro' }}</div>
                            </div>
                            <div class="payment-check">✓</div>
                        </div>
                    </label>
                    @endforeach
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label class="form-label">¿Tienes un cupón?</label>
                    <div style="display: flex; gap: 10px;">
                        <input type="text" name="codigo_cupon" class="form-input" placeholder="Ingresa tu código" value="{{ old('codigo_cupon') }}">
                        <button type="button" class="btn-black" style="padding: 0 20px; font-size: 14px;" onclick="alert('Funcionalidad de validación AJAX pendiente de implementación visual')">Aplicar</button>
                    </div>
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
                    @if(count($carritoDTO->items) > 0)
                        @foreach($carritoDTO->items as $item)
                            <div class="summary-item">
                                <div class="summary-item-info">
                                    <div class="summary-item-name">{{ $item->nombreProducto }}</div>
                                    <div class="summary-item-qty">
                                        Cant: {{ $item->cantidad }} | Talla: {{ $item->talla }}
                                    </div>
                                </div>
                                <div class="summary-item-price">
                                    $ {{ number_format($item->subtotal, 2) }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="summary-empty">
                            <p>Tu carrito parece estar vacío</p>
                            <a href="{{ route('catalogo') }}" class="btn-black">Ir a comprar</a>
                        </div>
                    @endif
                </div>

                @if(count($carritoDTO->items) > 0)
                    <div class="summary-breakdown">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>$ {{ number_format($totales['subtotal'], 2) }}</span>
                        </div>
                        
                        @if($totales['descuentos'] > 0)
                        <div class="summary-row" style="color: #00c851;">
                            <span>Descuento</span>
                            <span>- $ {{ number_format($totales['descuentos'], 2) }}</span>
                        </div>
                        @endif

                        <div class="summary-row">
                            <span>Envío</span>
                            @if($totales['costo_envio'] == 0)
                                <span class="free-badge">GRATIS</span>
                            @else
                                <span>$ {{ number_format($totales['costo_envio'], 2) }}</span>
                            @endif
                        </div>

                        <div class="summary-row">
                            <span>Impuestos (IGV 18%)</span>
                            <span>$ {{ number_format($totales['impuestos'], 2) }}</span>
                        </div>

                        <div class="summary-row summary-row-total">
                            <span>Total a Pagar</span>
                            <span class="total-amount">$ {{ number_format($totales['gran_total'], 2) }}</span>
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