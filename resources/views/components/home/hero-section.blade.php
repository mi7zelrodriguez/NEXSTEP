<section class="hero-section" id="heroSection">
    <div class="hero-slider" data-hero-slider>
        {{-- Slide 1 --}}
        <div class="hero-slide active" data-slide="1">
            <div class="hero-bg">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1920&q=90" 
                     alt="Colección 2025" 
                     class="hero-image">
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content-wrapper">
                <div class="container">
                    <div class="hero-content" data-reveal="fade-up">
                        <span class="hero-label" data-reveal-delay="100">SPRING/SUMMER 2025</span>
                        <h1 class="hero-title" data-reveal-delay="200">
                            <span class="title-line">VELOCIDAD</span>
                            <span class="title-line">REDEFINIDA</span>
                        </h1>
                        <p class="hero-description" data-reveal-delay="300">
                            Tecnología de vanguardia que rompe barreras. Diseño que inspira movimiento.
                        </p>
                        <div class="hero-actions" data-reveal-delay="400">
                            <a href="{{ route('catalogo') }}" class="btn-hero btn-hero-primary">
                                EXPLORAR COLECCIÓN
                                <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            <a href="#featured" class="btn-hero btn-hero-secondary">
                                VER DESTACADOS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Slide 2 --}}
        <div class="hero-slide" data-slide="2">
            <div class="hero-bg">
                <img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?w=1920&q=90" 
                     alt="Estilo Urbano" 
                     class="hero-image">
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content-wrapper">
                <div class="container">
                    <div class="hero-content" data-reveal="fade-up">
                        <span class="hero-label" data-reveal-delay="100">URBAN COLLECTION</span>
                        <h1 class="hero-title" data-reveal-delay="200">
                            <span class="title-line">DOMINA</span>
                            <span class="title-line">LAS CALLES</span>
                        </h1>
                        <p class="hero-description" data-reveal-delay="300">
                            Estilo streetwear que define tu identidad. Comodidad sin compromisos.
                        </p>
                        <div class="hero-actions" data-reveal-delay="400">
                            <a href="{{ route('catalogo', ['cat' => 'urbana']) }}" class="btn-hero btn-hero-primary">
                                COMPRAR AHORA
                                <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            <a href="#categories" class="btn-hero btn-hero-secondary">
                                VER CATEGORÍAS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Slide 3 --}}
        <div class="hero-slide" data-slide="3">
            <div class="hero-bg">
                <img src="https://images.unsplash.com/photo-1460353581641-37baddab0fa2?w=1920&q=90" 
                     alt="Performance Elite" 
                     class="hero-image">
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content-wrapper">
                <div class="container">
                    <div class="hero-content" data-reveal="fade-up">
                        <span class="hero-label" data-reveal-delay="100">ELITE PERFORMANCE</span>
                        <h1 class="hero-title" data-reveal-delay="200">
                            <span class="title-line">SUPERA TUS</span>
                            <span class="title-line">LÍMITES</span>
                        </h1>
                        <p class="hero-description" data-reveal-delay="300">
                            Ingeniería de precisión para atletas exigentes. Rendimiento sin igual.
                        </p>
                        <div class="hero-actions" data-reveal-delay="400">
                            <a href="{{ route('catalogo', ['cat' => 'running']) }}" class="btn-hero btn-hero-primary">
                                DESCUBRIR MÁS
                                <svg class="btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M4 10h12m0 0l-4-4m4 4l-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            <a href="#story" class="btn-hero btn-hero-secondary">
                                NUESTRA HISTORIA
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Controles del Slider --}}
    <div class="hero-controls">
        <div class="container">
            <button class="hero-nav hero-nav-prev" data-slide-prev aria-label="Anterior">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
            <div class="hero-indicators" data-indicators>
                <button class="indicator active" data-slide-to="1" aria-label="Slide 1"></button>
                <button class="indicator" data-slide-to="2" aria-label="Slide 2"></button>
                <button class="indicator" data-slide-to="3" aria-label="Slide 3"></button>
            </div>
            <button class="hero-nav hero-nav-next" data-slide-next aria-label="Siguiente">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="scroll-indicator" data-scroll-indicator>
        <div class="scroll-mouse">
            <div class="scroll-wheel"></div>
        </div>
        <span class="scroll-text">Scroll para explorar</span>
    </div>
</section>