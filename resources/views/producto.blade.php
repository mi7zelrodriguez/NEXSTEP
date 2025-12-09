@extends('layouts.app')

@section('content')
<div class="product-detail-container">

    <div class="product-breadcrumb">
        <a href="{{ route('home') }}" class="breadcrumb-link">Inicio</a>
        <span class="breadcrumb-sep">/</span>
        <a href="{{ route('catalogo') }}" class="breadcrumb-link">Catálogo</a>
        <span class="breadcrumb-sep">/</span>
        <span class="breadcrumb-current">{{ $producto->nombre }}</span>
    </div>

    <div class="product-layout">
        
        <div class="detail-gallery">
            <div class="main-image-wrapper">
                <img src="{{ $producto->imagen_principal }}" alt="{{ $producto->nombre }}" class="detail-main-img" id="mainImage">
                <div class="image-zoom-hint">Pasa el mouse para zoom</div>
            </div>
            
            @if($producto->imagenes->count() > 0)
            <div class="thumbnail-grid">
                <div class="thumbnail active" data-src="{{ $producto->imagen_principal }}">
                    <img src="{{ $producto->imagen_principal }}" alt="Principal">
                </div>
                @foreach($producto->imagenes as $img)
                    <div class="thumbnail" data-src="{{ asset('storage/'.$img->ruta_imagen) }}">
                        <img src="{{ asset('storage/'.$img->ruta_imagen) }}" alt="Vista {{ $loop->iteration }}">
                    </div>
                @endforeach
            </div>
            @endif
        </div>

        <div class="detail-info">
            
            <div class="product-badges">
                @php $stockTotal = $producto->variantes->sum('stock_cantidad'); @endphp
                
                @if($stockTotal > 0 && $stockTotal < 5)
                    <span class="badge badge-warning">⚡ Últimas unidades</span>
                @elseif($stockTotal == 0)
                    <span class="badge badge-danger" style="background:#ffebee; color:#c62828;">Agotado</span>
                @else
                    <span class="badge badge-stock">✓ En stock</span>
                @endif
            </div>

            <span class="detail-cat">{{ $producto->categoria->nombre ?? 'Colección' }}</span>
            <h1 class="detail-title">{{ $producto->nombre }}</h1>
            
            <div class="detail-price-section">
                <div class="detail-price">$ {{ number_format($producto->precio_base, 2) }}</div>
            </div>

            <div class="detail-desc">
                <p>{{ $producto->descripcion }}</p>
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="form-agregar-carrito">
                @csrf
                
                <div class="size-selector">
                    <span class="size-label">Seleccionar Talla</span>
                    
                    @if($producto->variantes->count() > 0)
                        <div class="sizes-grid">
                            @foreach($producto->variantes as $variante)
                                <label class="size-option {{ $variante->stock_cantidad == 0 ? 'sold-out' : '' }}">
                                    <input type="radio" 
                                           name="variante_id" 
                                           value="{{ $variante->id }}" 
                                           data-stock="{{ $variante->stock_cantidad }}"
                                           {{ $variante->stock_cantidad == 0 ? 'disabled' : '' }}
                                           required>
                                    <span class="size-box">{{ $variante->talla }}</span>
                                </label>
                            @endforeach
                        </div>
                        <small id="stockDisplay" style="color:#666; display:block; margin-top:10px; font-size:13px; min-height:20px;"></small>
                    @else
                        <p style="color:red; font-size:13px;">Producto no disponible temporalmente (Sin variantes).</p>
                    @endif
                </div>

                <div class="quantity-selector">
                    <span class="size-label">Cantidad</span>
                    <div class="quantity-controls">
                        <button type="button" class="qty-btn" onclick="updateQty(-1)">−</button>
                        
                        <input type="number" 
                               name="cantidad" 
                               id="cantidadInput" 
                               value="1" 
                               min="1" 
                               max="5" 
                               class="qty-input" 
                               readonly>
                        
                        <button type="button" class="qty-btn" onclick="updateQty(1)">+</button>
                    </div>
                </div>

                <div class="action-buttons">
                    <button type="submit" class="btn-add-large" {{ $stockTotal == 0 ? 'disabled style=opacity:0.5;cursor:not-allowed' : '' }}>
                        <span class="btn-text">{{ $stockTotal == 0 ? 'Agotado' : 'Añadir a la Cesta' }}</span>
                    </button>

                    <button type="button" 
                            class="btn-wishlist-large {{ in_array($producto->id, $wishlistIds) ? 'active' : '' }}" 
                            onclick="toggleWishlist('{{ $producto->id }}', this)">
                        ❤
                    </button>
                </div>
            </form>

            <div class="product-accordion">
                <div class="accordion-item">
                    <div class="accordion-header">
                        <span>Características</span>
                        <span class="accordion-icon">+</span>
                    </div>
                    <div class="accordion-content">
                        <ul class="detail-list">
                            <li>Diseño ergonómico avanzado</li>
                            <li>Suela de alta tracción</li>
                            <li>Materiales transpirables</li>
                            <li>Garantía de originalidad NEXSTEP</li>
                        </ul>
                    </div>
                </div>
                <div class="accordion-item">
                    <div class="accordion-header">
                        <span>Envíos y Devoluciones</span>
                        <span class="accordion-icon">+</span>
                    </div>
                    <div class="accordion-content">
                        <p style="font-size:14px; color:#666;">
                            Envíos gratuitos en pedidos superiores a $100. Devoluciones gratuitas dentro de los 30 días posteriores a la recepción.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection