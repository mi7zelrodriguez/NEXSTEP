@extends('layouts.app')

@section('content')
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-form-wrapper">
            <h1 class="auth-title">Bienvenido</h1>
            <p class="auth-subtitle">Ingresa tus credenciales para continuar.</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" required autofocus value="{{ old('email') }}">
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-input" required>
                </div>

                <div class="form-group" style="display:flex; gap:10px; align-items:center;">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember" style="font-size:0.9rem; cursor:pointer;">Recordarme</label>
                </div>

                <button type="submit" class="auth-btn">Entrar</button>
                
                <div class="auth-footer">
                    ¿No tienes cuenta? <a href="{{ route('registro') }}" class="auth-link">Regístrate</a>
                </div>
            </form>
        </div>
        <div class="auth-image">
            <img src="https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=800&q=80" alt="Login">
            <div class="auth-text-overlay">
                <div class="auth-quote">"EL ESTILO NUNCA DUERME."</div>
            </div>
        </div>
    </div>
</div>
@endsection