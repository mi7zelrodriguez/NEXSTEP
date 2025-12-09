<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>NEXSTEP | Official Store</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="page-{{ Route::currentRouteName() }}">
    
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('home') }}" class="brand">
                NEXSTEP
            </a>

            <nav class="nav-menu">
                <a href="{{ route('home') }}" class="nav-link">Inicio</a>
                <a href="{{ route('catalogo') }}" class="nav-link">Colección</a>
                <a href="{{ route('soporte') }}" class="nav-link">Soporte</a>
            </nav>

            <div class="nav-actions">
                <div class="search-wrapper">
                    <form action="{{ route('catalogo') }}" method="GET" class="search-form">
                        <input type="text" name="q" placeholder="Buscar..." class="search-input" value="{{ request('q') }}">
                        <button type="submit">🔍</button>
                    </form>
                </div>

                @guest
                    <a href="{{ route('login') }}" class="nav-link" style="font-size:13px; font-weight: 700; margin-right: 15px;">LOGIN</a>
                @else
                    <div class="user-menu-container">
                        <a href="{{ route('cliente.dashboard') }}" class="user-menu-trigger">
                            HOLA, {{ strtoupper(explode(' ', Auth::user()->nombre)[0]) }} <span class="arrow-down">▾</span>
                        </a>

                        <div class="user-dropdown-menu">
                            @if(Auth::user()->esAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="dropdown-item admin-item">
                                    <span class="icon">👑</span> Panel Admin
                                </a>
                                <div class="dropdown-divider"></div>
                            @endif

                            <a href="{{ route('cliente.dashboard') }}" class="dropdown-item">
                                <span class="icon">👤</span> Mi Cuenta
                            </a>
                            <a href="{{ route('cliente.pedidos') }}" class="dropdown-item">
                                <span class="icon">📦</span> Mis Pedidos
                            </a>
                            <a href="{{ route('cliente.wishlist') }}" class="dropdown-item">
                                <span class="icon">❤️</span> Wishlist
                            </a>

                            <div class="dropdown-divider"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item logout-item">
                                    <span class="icon">🚪</span> Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                <div class="cart-trigger" id="cartTrigger">
                    <div class="cart-btn-wrap">
                        <svg class="cart-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <path d="M16 10a4 4 0 0 1-8 0"></path>
                        </svg>
                        <span class="cart-count cart-count-number">
                            @php
                                // Obtener conteo desde el servicio (o sesión temporalmente)
                                // Idealmente esto se inyecta via View Composer, pero sesión es fallback seguro
                                echo session('cart_count', 0); 
                            @endphp
                        </span>
                    </div>
                    <span>CARRITO</span>
                </div>
            </div>
        </div>
    </header>

    @include('partials.cart-drawer')

    <main id="mainContent">
        @yield('content')
    </main>

    <footer style="background: #111; color: #fff; padding: 60px 0; margin-top: 60px;">
        <div class="container">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 40px;">
                <div>
                    <h4 style="margin-bottom:20px; text-transform:uppercase; letter-spacing:1px;">Ayuda</h4>
                    <ul style="line-height:2; color:#999; font-size:14px;">
                        <li><a href="#">Envíos y Entregas</a></li>
                        <li><a href="#">Devoluciones</a></li>
                        <li><a href="#">Opciones de Pago</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom:20px; text-transform:uppercase; letter-spacing:1px;">Empresa</h4>
                    <ul style="line-height:2; color:#999; font-size:14px;">
                        <li><a href="#">Noticias</a></li>
                        <li><a href="#">Carreras</a></li>
                        <li><a href="#">Inversores</a></li>
                    </ul>
                </div>
                <div>
                    <h4 style="margin-bottom:20px; text-transform:uppercase; letter-spacing:1px;">Social</h4>
                    <ul style="line-height:2; color:#999; font-size:14px;">
                        <li><a href="#">Instagram</a></li>
                        <li><a href="#">Twitter</a></li>
                        <li><a href="#">Facebook</a></li>
                    </ul>
                </div>
            </div>
            <div style="border-top: 1px solid #333; margin-top:40px; padding-top:20px; text-align:center; color:#555; font-size:12px;">
                &copy; {{ date('Y') }} NEXSTEP Inc. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    @if(session('success'))
        <input type="hidden" id="flash-success" value="{{ session('success') }}">
    @endif
    @if(session('error'))
        <input type="hidden" id="flash-error" value="{{ session('error') }}">
    @endif

    @stack('scripts')
</body>
</html>