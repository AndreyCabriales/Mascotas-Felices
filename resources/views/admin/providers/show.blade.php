@extends('layouts.auth')

@section('title', 'Detalle del Proveedor')

@section('content')
<div class="card">
    <h2>👁 Detalle del Proveedor</h2>

    <p><strong>Nombre:</strong> {{ $provider->name }}</p>
    <p><strong>Correo:</strong> {{ $provider->email }}</p>
    <p><strong>Telefono:</strong> {{ $provider->phone }}</p>
    <p><strong>Dirección:</strong> {{ $provider->address }}</p>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('admin.providers.edit', $provider->id) }}" class="btn">Editar</a>
        <a href="{{ route('admin.providers.index') }}" class="btn" style="background: var(--lila-suave)">Volver</a>
    </div>
</div>
@endsection