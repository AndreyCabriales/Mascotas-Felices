@extends('layouts.auth')

@section('title', 'Gestión de Proveedores')

@section('content')
<div class="card">
    <h2>Gestión de Proveedores</h2>
    <a href="{{ route('admin.providers.create') }}" class="btn mb-3">➕ Nuevo Proveedor</a>

    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Telefono</th>
                <th>Dirección</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($providers as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->phone }}</td>
                <td>{{ $p->address }}</td>
                <td>
                    <a href="{{ route('admin.providers.show', $p->id) }}" class="btn btn-sm">👁</a>
                    <a href="{{ route('admin.providers.edit', $p->id) }}" class="btn btn-sm">✏</a>
                    <form action="{{ route('admin.providers.destroy', $p->id) }}" method="POST" style="display:inline;">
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