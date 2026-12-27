@extends('layouts.app')

@push('styles')
    @vite([
        'resources/css/home/hero.css',
        'resources/css/home/featured.css',
        'resources/css/home/sections.css', {{-- Aquí está todo el resto del CSS --}}
        'resources/css/components/product-card.css'
    ])
@endpush

@section('content')
    {{-- Hero Section con Slider Premium --}}
    @include('components.home.hero-section')

    {{-- Productos Destacados --}}
    @include('components.home.featured-products', ['productos' => $destacados])

    {{-- Historia de Marca con Parallax --}}
    @include('components.home.brand-story')

    {{-- Categorías con Hover Effects --}}
    @include('components.home.category-showcase')

    {{-- Testimonios Animados --}}
    @include('components.home.testimonials')

    {{-- Newsletter con Animación --}}
    @include('components.home.newsletter')

    {{-- Instagram Feed --}}
    @include('components.home.instagram-feed')
@endsection

@push('scripts')
    @vite('resources/js/Modules/Home.js')
@endpush