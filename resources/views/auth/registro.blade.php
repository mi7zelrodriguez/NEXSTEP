@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/styles-auth.css') }}">
@endpush

@section('content')
<div class="auth-page">
    <div class="auth-container">
        <div class="auth-image">
            <img src="https://images.unsplash.com/photo-1552346154-21d32810aba3?w=800&q=80" alt="Registro">
            <div class="auth-text-overlay">
                <div class="auth-quote">"Únete a la élite del calzado urbano."</div>
            </div>
        </div>

        <div class="auth-form-wrapper">
            <h1 class="auth-title">Crear Cuenta</h1>
            <p class="auth-subtitle">Completa tus datos para comenzar.</p>

            <form action="{{ route('registro') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Nombre Completo</label>
                    <input type="text" name="name" class="form-input" placeholder="Ej. Alex Smith" value="{{ old('name') }}" required autofocus>
                    @error('name') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Correo Electrónico</label>
                    <input type="email" name="email" class="form-input" placeholder="tu@email.com" value="{{ old('email') }}" required>
                    @error('email') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-input" placeholder="********" required>
                    @error('password') <span class="error-msg">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Confirmar Contraseña</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="********" required>
                </div>

                <button type="submit" class="auth-btn">Registrarse</button>

                <div class="auth-footer">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="auth-link">Inicia Sesión</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection