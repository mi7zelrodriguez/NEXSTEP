@extends('layouts.app')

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
</div>

<section class="featured-section">
    <div class="container">
        <div class="featured-card reveal-up">
            <h2 class="featured-title">El Futuro del Calzado</h2>
            <p class="featured-text">
                Tecnología de punta para atletas de alto rendimiento. Diseño innovador que combina estilo y funcionalidad.
            </p>
            
            @if(isset($destacados) && count($destacados) > 0)
                <div class="product-grid" style="margin-top: 50px; text-align: left;">
                    @foreach($destacados as $prod)
                        <div class="product-card reveal">
                            <div class="card-img-wrapper">
                                <a href="{{ route('producto.show', $prod->id) }}">
                                    <img src="{{ $prod->imagen_principal }}" class="card-img">
                                </a>
                            </div>
                            <div class="card-info">
                                <h3 class="card-title">{{ $prod->nombre }}</h3>
                                <div class="card-price">$ {{ number_format($prod->precio_base, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="featured-stats">
                    <div class="stat-item"><div class="stat-number">10K+</div><div class="stat-label">Clientes</div></div>
                    <div class="stat-item"><div class="stat-number">500+</div><div class="stat-label">Productos</div></div>
                    <div class="stat-item"><div class="stat-number">98%</div><div class="stat-label">Satisfacción</div></div>
                </div>
            @endif

            <a href="{{ route('catalogo') }}" class="btn-black" style="margin-top: 30px;">IR A LA TIENDA</a>
        </div>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Compra por Categoría</h2>
        <div class="categories-grid">
            <a href="{{ route('catalogo', ['cat' => 'running']) }}" class="category-card reveal">
                <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&q=80')"></div>
                <div class="category-overlay"><h3 class="category-name">Running</h3></div>
            </a>
            <a href="{{ route('catalogo', ['cat' => 'urbana']) }}" class="category-card reveal">
                <div class="category-image" style="background-image: url('https://images.unsplash.com/photo-1556906781-9a412961c28c?w=600&q=80')"></div>
                <div class="category-overlay"><h3 class="category-name">Urbana</h3></div>
            </a>
        </div>
    </div>
</section>
@endsection