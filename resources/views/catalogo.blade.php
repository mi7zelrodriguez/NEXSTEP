@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-catalogo.css') }}">
@endpush

@section('content')
<div class="container catalog-section">

    @if(request('q'))
        <div class="search-results-header">
            <h2 class="section-title">Resultados para: "{{ request('q') }}"</h2>
            <a href="{{ route('catalogo') }}" class="btn-clear-search">Ver todo el catálogo</a>
        </div>
    @else
        <h2 class="section-title">
            {{ request('cat') ? strtoupper(request('cat')) : 'Nuevos Lanzamientos 🔥' }}
        </h2>
    @endif

    @if($productos->count() > 0)
        
        @if(!request('q') && !request('cat'))
        <div class="marquee-wrapper">
            <div class="marquee-track">
                @foreach($productos as $producto)
                    <div class="slider-card product-card">
                        <div class="card-img-wrapper">
                            <a href="{{ route('producto.show', $producto->id) }}">
                                <img src="{{ Str::startsWith($producto->imagen, 'http') ? $producto->imagen : asset('img/'.$producto->imagen) }}"
                                     class="card-img" 
                                     alt="{{ $producto->nombre }}">
                            </a>
                             <form class="form-add-cart" method="POST" action="{{ route('cart.add') }}">
                                @csrf
                                <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                                <button type="submit" class="btn-quick-add">+</button>
                            </form>
                        </div>
                        <div class="card-info">
                            <span class="card-cat">{{ optional($producto->categoria)->nombre ?? 'General' }}</span>
                            <h3 class="card-title">{{ $producto->nombre }}</h3>
                            <div class="card-price">$ {{ number_format($producto->precio, 2) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <h2 class="section-title" style="margin-top: 80px;">Colección Completa</h2>
        @endif

        <div class="product-grid">
            @foreach($productos as $producto)
                <div class="product-card reveal">
                    <div class="card-img-wrapper">
                        <a href="{{ route('producto.show', $producto->id) }}">
                            <img src="{{ Str::startsWith($producto->imagen, 'http') ? $producto->imagen : asset('img/'.$producto->imagen) }}"
                                class="card-img"
                                alt="{{ $producto->nombre }}"
                                onerror="this.src='https://via.placeholder.com/400x400?text=IMG'">
                        </a>

                        <form class="form-add-cart" method="POST" action="{{ route('cart.add') }}">
                            @csrf
                            <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                            <button type="submit" class="btn-quick-add">+</button>
                        </form>
                    </div>

                    <div class="card-info">
                        <span class="card-cat">{{ optional($producto->categoria)->nombre ?? 'General' }}</span>
                        <h3 class="card-title">{{ $producto->nombre }}</h3>
                        <div class="card-price">$ {{ number_format($producto->precio, 2) }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">🔍</div>
            <h3 class="empty-state-title">No se encontraron productos</h3>
            <p class="empty-state-text">Intenta con otro término de búsqueda.</p>
            <a href="{{ route('catalogo') }}" class="btn-black">Ver catálogo completo</a>
        </div>
    @endif

</div>
@endsection