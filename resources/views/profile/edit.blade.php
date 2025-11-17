@extends('layouts.main_template')

@section('title', 'Perfil de Usuario')

@section('content')
<div class="card" style="max-width: 600px; margin: 2rem auto; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: var(--color-principal);">👤 Mi Perfil</h2>

    @if (session('success'))
        <div style="color: green; text-align: center; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <div class="input-group" style="margin-bottom: 1.5rem;">
            <label for="name" style="font-weight: bold; color: var(--color-texto);">Nombre</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div class="input-group" style="margin-bottom: 1.5rem;">
            <label for="email" style="font-weight: bold; color: var(--color-texto);">Correo Electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div class="input-group" style="margin-bottom: 1.5rem;">
            <label for="password" style="font-weight: bold; color: var(--color-texto);">Nueva Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Dejar en blanco para no cambiar" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div class="input-group" style="margin-bottom: 1.5rem;">
            <label for="password_confirmation" style="font-weight: bold; color: var(--color-texto);">Confirmar Contraseña</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repite la nueva contraseña" style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 2rem;">
            <button type="submit" class="btn" style="background: var(--color-principal); color: white; padding: 0.8rem 1.5rem; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">
                Actualizar Perfil
            </button>

            {{-- Enlace para volver al Home --}}
            <a href="{{ route('home') }}" style="text-decoration: none; color: var(--color-principal); font-weight: bold; padding: 0.8rem 1.5rem; border: 1px solid var(--color-principal); border-radius: 8px; transition: 0.3s;">
                ← Volver al Inicio
            </a>
        </div>
    </form>
</div>
@endsection