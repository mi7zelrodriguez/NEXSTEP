<section class="featured-section" id="featured">
    <div class="featured-background">
        <div class="featured-gradient"></div>
    </div>

    <div class="container">
        @include('components.ui.section-header', [
            'label' => 'LO MÁS VENDIDO',
            'title' => 'Productos Destacados',
            'description' => 'Descubre nuestra selección exclusiva de calzado premium que está marcando tendencia'
        ])

        @if(isset($productos) && $productos->count() > 0)
            <div class="featured-grid" data-featured-grid>
                @foreach($productos as $index => $producto)
                    @include('components.ui.product-card', [
                        'producto' => $producto,
                        'index' => $index,
                        'featured' => true
                    ])
                @endforeach
            </div>

            <div class="featured-cta" data-reveal="fade-up">
                <a href="{{ route('catalogo') }}" class="btn-featured">
                    VER TODA LA COLECCIÓN
                    <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        @else
            {{-- Fallback si no hay productos --}}
            <div class="featured-stats-wrapper" data-reveal="fade-up">
                <div class="featured-stats">
                    <div class="stat-item" data-counter>
                        <div class="stat-number" data-target="10000">0</div>
                        <div class="stat-label">Clientes Satisfechos</div>
                        <div class="stat-description">En todo el mundo</div>
                    </div>
                    <div class="stat-item" data-counter>
                        <div class="stat-number" data-target="500">0</div>
                        <div class="stat-label">Productos Premium</div>
                        <div class="stat-description">Siempre disponibles</div>
                    </div>
                    <div class="stat-item" data-counter>
                        <div class="stat-number" data-target="98">0</div>
                        <div class="stat-label">% Satisfacción</div>
                        <div class="stat-description">Garantía total</div>
                    </div>
                    <div class="stat-item" data-counter>
                        <div class="stat-number" data-target="24">0</div>
                        <div class="stat-label">Horas de Envío</div>
                        <div class="stat-description">Entrega rápida</div>
                    </div>
                </div>
            </div>

            <div class="featured-cta" data-reveal="fade-up">
                <a href="{{ route('catalogo') }}" class="btn-featured">
                    EXPLORAR CATÁLOGO COMPLETO
                    <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            </div>
        @endif
    </div>
</section>