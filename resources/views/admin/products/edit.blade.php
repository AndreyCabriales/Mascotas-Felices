@extends('layouts.auth')

@section('title', 'Editar Producto')

@section('content')
<div class="card">
    <h2>✏ Editar Producto</h2>
    <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
        @csrf
        @method('PUT')

        <div class="input-group">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" value="{{ $product->name }}" required>
        </div>

        <div class="input-group">
            <label for="description">Descripción</label>
            <textarea id="description" name="description" rows="3">{{ $product->description }}</textarea>
        </div>
        
        <div class="input-group">
            <label for="category">Categoría</label>
            <input type="text" id="category" name="category" value="{{ $product->category }}" required>
        </div>

        <div class="input-group">
            <label for="stock">Stock</label>
            <input type="number" id="stock" name="stock" min="0" value="{{ $product->stock }}" required>
        </div>

        <div class="input-group">
            <label for="price">Precio</label>
            <input type="number" id="price" name="price" step="0.01" value="{{ $product->price }}" required>
        </div>

        <div class="input-group">
            <label for="provider_id">Proveedor</label>
            <select id="provider_id" name="provider_id" required>
                <option value="">Selecciona un proveedor</option>
                    @foreach ($providers as $provider)
                        <option value="{{ $provider->id }}" {{ old('provider_id', $product->provider_id ?? '') == $provider->id ? 'selected' : '' }}>
                        {{ $provider->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">Actualizar</button>
        <a href="{{ route('admin.products.index') }}" class="btn" style="background: var(--lila-suave)">Cancelar</a>
    </form>
</div>
@endsection