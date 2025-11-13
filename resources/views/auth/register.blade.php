@extends('layouts.auth')

@section('title', 'Registro - Mascotas Felices')

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h1 class="titulo">🐾 Crear Cuenta</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="input-group">
                <label for="name">Nombre completo</label>
                <input type="text" name="name" id="name" placeholder="Tu nombre" required>
            </div>
            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" id="email" placeholder="tu@correo.com" required>
            </div>
            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>
            <div class="input-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn">Registrarse</button>
        </form>
        <p class="link">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
    </div>
</div>
@endsection