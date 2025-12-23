@extends('layouts.app')

@push('styles')
    @vite([
        'resources/css/catalogo/index.css',
        'resources/css/catalogo/filters.css',
        'resources/css/catalogo/grid.css'
    ])
@endpush

@section('content')
<div class="catalog-page">
    <div class="catalog-container">
        
        {{-- Header del Catálogo --}}
        <div class="catalog-header">
            <div class="catalog-header-top">
                @if(request('q'))
                    <h1 class="catalog-title">
                        <span class="catalog-title-icon">🔍</span>
                        Resultados para: "{{ request('q') }}"
                    </h1>
                @elseif(request('categoria'))
                    <h1 class="catalog-title">
                        {{ ucfirst(request('categoria')) }}
                    </h1>
                @else
                    <h1 class="catalog-title">
                        <span class="catalog-title-icon">🔥</span>
                        Colección Completa
                    </h1>
                @endif

                <button class="mobile-filter-trigger" data-mobile-filter-trigger>
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor">
                        <path d="M2 4h16M2 10h10M2 16h6" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Filtros
                </button>
            </div>

            {{-- Toolbar --}}
            <div class="catalog-toolbar">
                <div class="toolbar-left">
                    <div class="results-count">
                        <strong>{{ $productos->total() }}</strong> productos encontrados
                    </div>

                    <div class="active-filters" data-active-filters>
                        {{-- Se llena dinámicamente con JS --}}
                    </div>

                    <button class="clear-filters-btn" data-clear-filters style="display: none;">
                        Limpiar filtros
                    </button>
                </div>

                <div class="toolbar-right">
                    <label class="sort-label">Ordenar por:</label>
                    <select class="sort-select" data-sort-select>
                        <option value="reciente" {{ request('orden') == 'reciente' ? 'selected' : '' }}>
                            Más recientes
                        </option>
                        <option value="precio_asc" {{ request('orden') == 'precio_asc' ? 'selected' : '' }}>
                            Precio: Menor a Mayor
                        </option>
                        <option value="precio_desc" {{ request('orden') == 'precio_desc' ? 'selected' : '' }}>
                            Precio: Mayor a Menor
                        </option>
                        <option value="nombre" {{ request('orden') == 'nombre' ? 'selected' : '' }}>
                            Nombre A-Z
                        </option>
                    </select>
                </div>
            </div>
        </div>

        @if($productos->count() > 0)
            <div class="catalog-layout">
                
                {{-- SIDEBAR DE FILTROS (Desktop) --}}
                <aside class="catalog-filters" data-catalog-filters>
                    <div class="filters-header">
                        <h3 class="filters-title">Filtros</h3>
                        <button class="filters-reset" data-clear-filters>Limpiar todo</button>
                    </div>

                    {{-- Filtro de Categorías --}}
                    <div class="filter-group">
                        <label class="filter-label">Categorías</label>
                        <div class="filter-categories">
                            <a href="{{ route('catalogo') }}" 
                               class="category-option {{ !request('categoria') ? 'active' : '' }}"
                               data-category-filter="all">
                                <span class="category-icon">🏠</span>
                                Todas
                                <span class="category-count">{{ $productos->total() }}</span>
                            </a>

                            @foreach($categorias as $categoria)
                                <a href="{{ route('catalogo', ['categoria' => $categoria->slug]) }}" 
                                   class="category-option {{ request('categoria') == $categoria->slug ? 'active' : '' }}"
                                   data-category-filter="{{ $categoria->slug }}">
                                    <span class="category-icon">
                                        @switch($categoria->slug)
                                            @case('running') 🏃 @break
                                            @case('urbana') 🏙️ @break
                                            @case('training') 💪 @break
                                            @case('basketball') 🏀 @break
                                            @default 👟
                                        @endswitch
                                    </span>
                                    {{ $categoria->nombre }}
                                    <span class="category-count">{{ $categoria->productos->count() }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Filtro de Precio --}}
                    <div class="filter-group">
                        <label class="filter-label">Rango de Precio</label>
                        <div class="price-inputs">
                            <div class="price-input-group">
                                <label class="price-input-label">Mínimo</label>
                                <input type="number" 
                                       class="price-input" 
                                       placeholder="${{ number_format($precioMin, 0) }}" 
                                       value="{{ request('precio_min') }}"
                                       data-price-input="min"
                                       min="{{ $precioMin }}"
                                       max="{{ $precioMax }}">
                            </div>
                            <div class="price-input-group">
                                <label class="price-input-label">Máximo</label>
                                <input type="number" 
                                       class="price-input" 
                                       placeholder="${{ number_format($precioMax, 0) }}" 
                                       value="{{ request('precio_max') }}"
                                       data-price-input="max"
                                       min="{{ $precioMin }}"
                                       max="{{ $precioMax }}">
                            </div>
                        </div>
                        <div class="price-range-display">
                            <span>${{ number_format($precioMin, 0) }}</span>
                            <span>→</span>
                            <span>${{ number_format($precioMax, 0) }}</span>
                        </div>
                    </div>

                    {{-- Filtro de Tallas --}}
                    @if($tallasDisponibles->count() > 0)
                    <div class="filter-group">
                        <label class="filter-label">Tallas Disponibles</label>
                        <div class="size-options">
                            @foreach($tallasDisponibles as $talla)
                                @php
                                    $tallasActivas = request('tallas') ? explode(',', request('tallas')) : [];
                                @endphp
                                <div>
                                    <input type="checkbox" 
                                           id="size-{{ $talla }}" 
                                           class="size-checkbox"
                                           value="{{ $talla }}"
                                           {{ in_array($talla, $tallasActivas) ? 'checked' : '' }}
                                           data-size-checkbox>
                                    <label for="size-{{ $talla }}" class="size-label">
                                        {{ $talla }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Información adicional --}}
                    <div class="filter-group" style="border: none; padding-top: 20px;">
                        <div style="background: #f9f9f9; padding: 20px; border-radius: 12px; text-align: center;">
                            <div style="font-size: 32px; margin-bottom: 10px;">🚚</div>
                            <div style="font-weight: 700; margin-bottom: 5px;">Envío Gratis</div>
                            <div style="font-size: 13px; color: #666;">En pedidos superiores a $100</div>
                        </div>
                    </div>
                </aside>

                {{-- GRID DE PRODUCTOS --}}
                <div class="catalog-content">
                    <div class="catalog-grid" data-catalog-grid>
                        @foreach($productos as $index => $producto)
                            @include('components.ui.product-card', [
                                'producto' => $producto,
                                'index' => $index
                            ])
                        @endforeach
                    </div>

                    {{-- Paginación --}}
                    <div class="catalog-pagination">
                        {{ $productos->links() }}
                    </div>
                </div>
            </div>

        @else
            {{-- Estado Vacío --}}
            <div class="catalog-empty">
                <div class="empty-icon">🔍</div>
                <h2 class="empty-title">No se encontraron productos</h2>
                <p class="empty-text">
                    No hay productos que coincidan con tu búsqueda. 
                    Intenta ajustar los filtros o explorar otras categorías.
                </p>
                <div class="empty-actions">
                    <a href="{{ route('catalogo') }}" class="btn-black">Ver todo el catálogo</a>
                    @if(request('q') || request('categoria') || request('precio_min') || request('tallas'))
                        <button class="btn-black" data-clear-filters style="background: #f0f0f0; color: #111;">
                            Limpiar filtros
                        </button>
                    @endif
                </div>
            </div>
        @endif

    </div>
</div>

{{-- MOBILE FILTERS DRAWER --}}
<div class="filters-backdrop" data-filters-backdrop>
    <div class="filters-drawer" data-filters-drawer>
        <div class="filters-drawer-header">
            <h3 class="drawer-title">Filtros</h3>
            <button class="drawer-close" data-drawer-close>×</button>
        </div>

        <div class="catalog-filters">
            {{-- Mismo contenido que el sidebar de desktop --}}
            <div class="filter-group">
                <label class="filter-label">Categorías</label>
                <div class="filter-categories">
                    <a href="{{ route('catalogo') }}" 
                       class="category-option {{ !request('categoria') ? 'active' : '' }}"
                       data-category-filter="all">
                        <span class="category-icon">🏠</span>
                        Todas
                    </a>

                    @foreach($categorias as $categoria)
                        <a href="{{ route('catalogo', ['categoria' => $categoria->slug]) }}" 
                           class="category-option {{ request('categoria') == $categoria->slug ? 'active' : '' }}"
                           data-category-filter="{{ $categoria->slug }}">
                            <span class="category-icon">
                                @switch($categoria->slug)
                                    @case('running') 🏃 @break
                                    @case('urbana') 🏙️ @break
                                    @case('training') 💪 @break
                                    @case('basketball') 🏀 @break
                                    @default 👟
                                @endswitch
                            </span>
                            {{ $categoria->nombre }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="filter-group">
                <label class="filter-label">Rango de Precio</label>
                <div class="price-inputs">
                    <div class="price-input-group">
                        <label class="price-input-label">Mínimo</label>
                        <input type="number" 
                               class="price-input" 
                               placeholder="${{ number_format($precioMin, 0) }}" 
                               value="{{ request('precio_min') }}"
                               data-price-input="min">
                    </div>
                    <div class="price-input-group">
                        <label class="price-input-label">Máximo</label>
                        <input type="number" 
                               class="price-input" 
                               placeholder="${{ number_format($precioMax, 0) }}" 
                               value="{{ request('precio_max') }}"
                               data-price-input="max">
                    </div>
                </div>
            </div>

            @if($tallasDisponibles->count() > 0)
            <div class="filter-group">
                <label class="filter-label">Tallas</label>
                <div class="size-options">
                    @foreach($tallasDisponibles as $talla)
                        @php
                            $tallasActivas = request('tallas') ? explode(',', request('tallas')) : [];
                        @endphp
                        <div>
                            <input type="checkbox" 
                                   id="size-mobile-{{ $talla }}" 
                                   class="size-checkbox"
                                   value="{{ $talla }}"
                                   {{ in_array($talla, $tallasActivas) ? 'checked' : '' }}
                                   data-size-checkbox>
                            <label for="size-mobile-{{ $talla }}" class="size-label">
                                {{ $talla }}
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="filters-drawer-footer">
            <button class="drawer-apply-btn" data-drawer-close>
                Aplicar Filtros
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/Modules/Catalogo.js')
@endpush