@extends('layouts.auth')

@section('title', 'Detalle del Producto')

@section('content')
<div class="card">
    <h2>👁 Detalle del Producto</h2>

    <p><strong>Nombre:</strong> {{ $product->name }}</p>
    <p><strong>Categoría:</strong> {{ $product->category }}</p>
    <p><strong>Precio:</strong> ${{ number_format($product->price, 2) }}</p>
    <p><strong>Stock disponible:</strong> {{ $product->stock }}</p>
    <p><strong>Descripción:</strong> {{ $product->description }}</p>

    <div style="margin-top: 1.5rem;">
        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn">Editar</a>
        <a href="{{ route('admin.products.index') }}" class="btn" style="background: var(--lila-suave)">Volver</a>
    </div>
</div>
@endsection