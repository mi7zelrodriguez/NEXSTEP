<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NEXSTEP | Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand">
            NEXSTEP <span style="opacity:0.5; font-weight:300;">ADMIN</span>
        </a>

        <div class="nav-group">
            <div class="nav-label">Principal</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span>📊</span> Dashboard
            </a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Tienda</div>
            <a href="{{ route('admin.productos.index') }}" class="nav-link {{ request()->routeIs('admin.productos.*') ? 'active' : '' }}">
                <span>👟</span> Productos
            </a>
            <a href="{{ route('admin.ventas.index') }}" class="nav-link {{ request()->routeIs('admin.ventas.*') ? 'active' : '' }}">
                <span>📦</span> Pedidos
            </a>
        </div>

        <div class="nav-group" style="margin-top: auto;">
            <a href="{{ route('home') }}" target="_blank" class="nav-link"><span>🌐</span> Ver Tienda</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link logout" style="width:100%; text-align:left; border:none; background:none; cursor:pointer;">
                    <span>🚪</span> Cerrar Sesión
                </button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        @if(session('success'))
            <div class="alert-success" style="background:#d1fae5; color:#065f46; padding:15px; border-radius:8px; margin-bottom:20px;">
                ✅ {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
