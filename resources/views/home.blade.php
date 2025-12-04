@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-home.css') }}">
@endpush

@section('content')
<div class="hero-slider">
    <div class="slide active">
        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1600&q=80" alt="Hero 1">
        <div class="hero-content">
            <span class="hero-supertitle">COLECCIÓN 2025</span>
            <h1 class="hero-title">VELOCIDAD<br>PURA</h1>
            <a href="{{ route('catalogo') }}" class="btn-hero">VER COLECCIÓN</a>
        </div>
    </div>

    <div class="slide">
        <img src="https://images.unsplash.com/photo-1556906781-9a412961c28c?w=1600&q=80" alt="Hero 2">
        <div class="hero-content">
            <span class="hero-supertitle">ESTILO URBANO</span>
            <h1 class="hero-title">DOMINA LAS<br>CALLES</h1>
            <a href="{{ route('catalogo') }}" class="btn-hero">COMPRAR AHORA</a>
        </div>
    </div>

    <div class="slide">
        <img src="https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=1600&q=80" alt="Hero 3">
        <div class="hero-content">
            <span class="hero-supertitle">PERFORMANCE</span>
            <h1 class="hero-title">SIN LÍMITES</h1>
            <a href="{{ route('catalogo') }}" class="btn-hero">DESCUBRIR</a>
        </div>
    </div>
</div>

<section class="featured-section">
    <div class="container">
        <div class="featured-card reveal-up">
            <h2 class="featured-title">El Futuro del Calzado</h2>
            <p class="featured-text">
                Tecnología de punta para atletas de alto rendimiento. Diseño innovador que combina estilo y funcionalidad.
            </p>
            <div class="featured-stats">
                <div class="stat-item">
                    <div class="stat-number">10K+</div>
                    <div class="stat-label">Clientes Felices</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Productos Premium</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfacción</div>
                </div>
            </div>
            <a href="{{ route('catalogo') }}" class="btn-black">IR A LA TIENDA</a>
        </div>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Compra por Categoría</h2>

        <div class="categories-grid">
            <a href="{{ route('catalogo', ['cat' => 'running']) }}" class="category-card reveal">
                <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80')"></div>
                <div class="category-overlay">
                    <h3 class="category-name">Running</h3>
                    <p class="category-desc">Para corredores exigentes</p>
                </div>
            </a>

            <a href="{{ route('catalogo', ['cat' => 'urbana']) }}" class="category-card reveal">
                <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1556906781-9a412961c28c?w=600&q=80')"></div>
                <div class="category-overlay">
                    <h3 class="category-name">Urbana</h3>
                    <p class="category-desc">Estilo diario</p>
                </div>
            </a>
            
             <a href="{{ route('catalogo') }}" class="category-card reveal">
                <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1549298916-b41d501d3772?w=600&q=80')"></div>
                <div class="category-overlay">
                    <h3 class="category-name">Lifestyle</h3>
                    <p class="category-desc">Tendencia pura</p>
                </div>
            </a>
            
            <a href="{{ route('catalogo') }}" class="category-card reveal">
                <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=600&q=80')"></div>
                <div class="category-overlay">
                    <h3 class="category-name">Training</h3>
                    <p class="category-desc">Entrena duro</p>
                </div>
            </a>
        </div>
    </div>
</section>

<section class="benefits-section">
    <div class="container">
        <div class="benefits-grid">
            <div class="benefit-card reveal">
                <div class="benefit-icon">🚚</div>
                <h3 class="benefit-title">Envío Gratis</h3>
                <p class="benefit-desc">En compras superiores a $100</p>
            </div>

            <div class="benefit-card reveal">
                <div class="benefit-icon">↩️</div>
                <h3 class="benefit-title">Devolución 30 Días</h3>
                <p class="benefit-desc">Sin preguntas, garantizado</p>
            </div>

            <div class="benefit-card reveal">
                <div class="benefit-icon">✔</div>
                <h3 class="benefit-title">100% Original</h3>
                <p class="benefit-desc">Productos auténticos certificados</p>
            </div>

            <div class="benefit-card reveal">
                <div class="benefit-icon">💳</div>
                <h3 class="benefit-title">Pago Seguro</h3>
                <p class="benefit-desc">Encriptación SSL 256-bit</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content reveal">
            <h2 class="cta-title">¿Necesitas Ayuda para Elegir?</h2>
            <p class="cta-text">Nuestro equipo de expertos está aquí para asesorarte</p>
            <div class="cta-buttons">
                <a href="{{ route('soporte') }}" class="btn-cta primary">Contactar Soporte</a>
                <a href="{{ route('catalogo') }}" class="btn-cta secondary">Ver Catálogo</a>
            </div>
        </div>
    </div>
</section>
@endsection