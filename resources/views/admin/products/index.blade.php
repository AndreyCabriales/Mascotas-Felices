@extends('layouts.auth')

@section('title', 'Gestión de Productos')

@section('content')
<div class="card">
    <h2>Gestión de Productos</h2>
    <a href="{{ route('admin.products.create') }}" class="btn mb-3">➕ Nuevo Producto</a>

    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Stock</th>
                <th>Precio</th>
                <th>Proveedor</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->description }}</td>
                <td>{{ $p->category }}</td>
                <td>{{ $p->stock }}</td>
                <td>${{ number_format($p->price, 2) }}</td>
                <td>{{ $p->provider->name ?? 'Sin proveedor' }}</td>
                <td>
                    <a href="{{ route('admin.products.show', $p->id) }}" class="btn btn-sm">👁</a>
                    <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm">✏</a>
                    <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">🗑</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection