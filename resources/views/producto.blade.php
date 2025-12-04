@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-producto.css') }}">
@endpush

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
                @php
                    $imgUrl = Str::startsWith($producto->imagen, 'http') ? $producto->imagen : asset('img/'.$producto->imagen);
                @endphp
                <img src="{{ $imgUrl }}" alt="{{ $producto->nombre }}" class="detail-main-img" id="mainImage">
            </div>
        </div>

        <div class="detail-info">
            <div class="product-badges">
                @if($producto->stock < 10)
                    <span class="badge badge-warning">⚡ Últimas unidades</span>
                @endif
                <span class="badge badge-stock">✓ En stock: {{ $producto->stock }}</span>
            </div>

            <span class="detail-cat">{{ optional($producto->categoria)->nombre }}</span>
            <h1 class="detail-title">{{ $producto->nombre }}</h1>
            <div class="detail-price-section">
                <div class="detail-price">$ {{ number_format($producto->precio, 2) }}</div>
            </div>

            <div class="detail-desc">
                <p>{{ $producto->descripcion }}</p>
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="form-agregar-carrito">
                @csrf
                <input type="hidden" name="id_producto" value="{{ $producto->id }}">
                
                <div class="size-selector">
                    <span class="size-label">Seleccionar Talla</span>
                    <div class="sizes-grid">
                        @foreach([38, 39, 40, 41, 42, 43] as $talla)
                        <label class="size-option">
                            <input type="radio" name="talla" value="{{ $talla }}" required>
                            <span class="size-box">EU {{ $talla }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="action-buttons">
                    <button type="submit" class="btn-add-large">
                        <span class="btn-text">Añadir a la Cesta</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection