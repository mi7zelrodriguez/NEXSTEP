@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-cliente.css') }}">
@endpush

@section('content')
<div class="account-layout">
    <aside class="account-nav">
        <div class="account-welcome">Bienvenido de nuevo,</div>
        <div class="account-name">{{ Auth::user()->name }}</div>
        
        <ul class="account-menu">
            <li>
                <a href="{{ route('cliente.dashboard') }}" class="account-link {{ request()->routeIs('cliente.dashboard') ? 'active' : '' }}">
                    <span>📊</span> Resumen
                </a>
            </li>
            <li>
                <a href="{{ route('cliente.pedidos') }}" class="account-link {{ request()->routeIs('cliente.pedidos') ? 'active' : '' }}">
                    <span>📦</span> Mis Pedidos
                </a>
            </li>
            <li>
                <a href="{{ route('cliente.wishlist') }}" class="account-link {{ request()->routeIs('cliente.wishlist') ? 'active' : '' }}">
                    <span>❤️</span> Wishlist
                </a>
            </li>
            <li style="margin-top: 30px;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="account-link" style="background:none; border:none; width:100%; cursor:pointer; color: #ff3b30;">
                        <span>🚪</span> Cerrar Sesión
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <div class="account-content">
        @yield('client-content')
    </div>
</div>
@endsection