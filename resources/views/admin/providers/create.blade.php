@extends('layouts.auth')

@section('title', 'Agregar Proveedor')

@section('content')
<div class="card">
    <h2>➕ Agregar Proveedor</h2>
    <form method="POST" action="{{ route('admin.providers.store') }}">
        @csrf

        <div class="input-group">
            <label for="name">Nombre del Proveedor</label>
            <input type="text" id="name" name="name" required>
        </div>

        <div class="input-group">
            <label for="email">Correo</label>
            <input type="text" id="email" name="email" required>
        </div>

        <div class="input-group">
            <label for="phone">Telefono</label>
            <input type="number" id="phone" name="phone" required>
        </div>

        <div class="input-group">
            <label for="address">Dirección</label>
            <input type="text" id="address" name="address" required>
        </div>

        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('admin.providers.index') }}" class="btn" style="background: var(--lila-suave)">Cancelar</a>
    </form>
</div>
@endsection