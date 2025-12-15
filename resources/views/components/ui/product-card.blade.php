<article class="product-card {{ $featured ?? false ? 'product-card-featured' : '' }}" 
         data-reveal="fade-up" 
         data-reveal-delay="{{ ($index ?? 0) * 100 }}">
    
    <div class="product-image-wrapper">
        <a href="{{ route('producto.show', $producto->id) }}" class="product-link">
            <div class="product-image-container">
                <img src="{{ $producto->imagen_principal }}" 
                     alt="{{ $producto->nombre }}" 
                     class="product-image"
                     loading="lazy">
                
                {{-- Imagen Hover (si existe segunda imagen) --}}
                @if($producto->imagenes && $producto->imagenes->count() > 1)
                    <img src="{{ $producto->imagenes[1]->url ?? $producto->imagen_principal }}" 
                         alt="{{ $producto->nombre }}" 
                         class="product-image-hover"
                         loading="lazy">
                @endif
            </div>

            {{-- Badges --}}
            <div class="product-badges">
                @if($producto->es_nuevo ?? false)
                    <span class="badge badge-new">NUEVO</span>
                @endif
                @if($producto->descuento ?? false)
                    <span class="badge badge-sale">-{{ $producto->descuento }}%</span>
                @endif
                @if($producto->stock_bajo ?? false)
                    <span class="badge badge-stock">ÚLTIMAS UNIDADES</span>
                @endif
            </div>
        </a>

        {{-- Quick Actions --}}
        <div class="product-actions">
            <button class="action-btn" 
                    data-wishlist-toggle 
                    data-product-id="{{ $producto->id }}"
                    aria-label="Agregar a favoritos">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                    <path d="M10 18.35l-1.45-1.32C3.4 12.36 0 9.28 0 5.5 0 2.42 2.42 0 5.5 0 7.24 0 8.91.81 10 2.09 11.09.81 12.76 0 14.5 0 17.58 0 20 2.42 20 5.5c0 3.78-3.4 6.86-8.55 11.54L10 18.35z"/>
                </svg>
            </button>
            <button class="action-btn" 
                    data-quick-view 
                    data-product-id="{{ $producto->id }}"
                    aria-label="Vista rápida">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                    <path d="M1 10s3-7 9-7 9 7 9 7-3 7-9 7-9-7-9-7z"/>
                    <circle cx="10" cy="10" r="3"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-info">
        <div class="product-category">
            {{ $producto->categoria->nombre ?? 'Calzado' }}
        </div>
        
        <h3 class="product-title">
            <a href="{{ route('producto.show', $producto->id) }}">
                {{ $producto->nombre }}
            </a>
        </h3>

        @if($producto->descripcion_corta ?? false)
            <p class="product-description">
                {{ Str::limit($producto->descripcion_corta, 60) }}
            </p>
        @endif

        <div class="product-footer">
            <div class="product-price">
                @if($producto->precio_anterior ?? false)
                    <span class="price-original">${{ number_format($producto->precio_anterior, 2) }}</span>
                @endif
                <span class="price-current">${{ number_format($producto->precio_base, 2) }}</span>
            </div>

            {{-- Variantes de Color --}}
            @if($producto->variantes && $producto->variantes->count() > 0)
                <div class="product-colors">
                    @foreach($producto->variantes->unique('color')->take(4) as $variante)
                        <span class="color-dot" 
                              @style(['background-color' => $variante->color_hex ?? '#000'])
                              title="{{ $variante->color ?? 'Color' }}"></span>
                    @endforeach
                    @if($producto->variantes->unique('color')->count() > 4)
                        <span class="color-more">+{{ $producto->variantes->unique('color')->count() - 4 }}</span>
                    @endif
                </div>
            @endif
        </div>

        {{-- Rating (si existe) --}}
        @if($producto->rating ?? false)
            <div class="product-rating">
                <div class="stars">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="star {{ $i <= $producto->rating ? 'star-filled' : '' }}" 
                             width="14" height="14" viewBox="0 0 14 14" fill="currentColor">
                            <path d="M7 0l1.545 4.755h5l-4.045 2.94 1.545 4.755L7 9.51l-4.045 2.94 1.545-4.755L.455 4.755h5L7 0z"/>
                        </svg>
                    @endfor
                </div>
                <span class="rating-count">({{ $producto->reviews_count ?? 0 }})</span>
            </div>
        @endif
    </div>
</article>