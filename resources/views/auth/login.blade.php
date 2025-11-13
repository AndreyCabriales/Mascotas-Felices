@extends('layouts.auth')

@section('title', 'Iniciar Sesión - Mascotas Felices')

@section('content')
<div class="container">
    <div class="card">
        <h1 class="titulo">🐾 Iniciar Sesión</h1>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" id="email" placeholder="tu@correo.com" required>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn">Entrar</button>

            @error('email')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </form>

        <p class="link">¿No tienes cuenta? 
            <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>
    </div>
</div>
@endsection
