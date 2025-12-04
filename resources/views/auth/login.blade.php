@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-container">
        
        <div class="auth-form-wrapper">
            <h1 class="auth-title">Bienvenido</h1>
            <p class="auth-subtitle">Ingresa tus credenciales para continuar.</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-input" placeholder="tu@email.com" value="{{ old('email') }}" required autofocus>
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-input" placeholder="********" required>
                </div>

                <div class="form-group" style="display:flex; align-items:center; gap:10px;">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember" style="font-size:0.9rem; color:#666; cursor:pointer;">Recordarme</label>
                </div>

                <button type="submit" class="auth-btn">Entrar</button>

                <div class="auth-footer">
                    ¿No tienes cuenta? <a href="{{ route('registro') }}" class="auth-link">Regístrate gratis</a>
                </div>
            </form>
        </div>

        <div class="auth-image">
            <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=800&q=80" alt="Login">
            <div class="auth-text-overlay">
                <div class="auth-quote">"El estilo nunca duerme."</div>
            </div>
        </div>

    </div>
</div>
@endsection