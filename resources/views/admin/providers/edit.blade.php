@extends('layouts.auth')

@section('title', 'Editar Proveedor')

@section('content')
<div class="card">
    <h2>✏ Editar Proveedor</h2>
    <form method="POST" action="{{ route('admin.providers.update', $provider->id) }}">
        @csrf
        @method('PUT')

        <div class="input-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ $provider->name }}" required>
        </div>

        <div class="input-group">
            <label for="email">Correo</label>
            <input type="text" id="email" name="email" value="{{ $provider->email }}" required>
        </div>
        
        <div class="input-group">
            <label for="phone">Telefono</label>
            <input type="number" id="phone" name="phone" value="{{ $provider->phone }}" required>
        </div>

        <div class="input-group">
            <label for="address">Dirección</label>
            <input type="text" id="address" name="address" min="0" value="{{ $provider->address }}" required>
        </div>

        <button type="submit" class="btn">Actualizar</button>
        <a href="{{ route('admin.providers.index') }}" class="btn" style="background: var(--lila-suave)">Cancelar</a>
    </form>
</div>
@endsection