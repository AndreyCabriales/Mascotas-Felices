@extends('layouts.auth')

@section('title', 'Gestión de Clientes')

@section('content')
<div class="card">
    <h2>Gestión de Clientes</h2>
    <a href="{{ route('clients.create') }}" class="btn mb-3">➕ Nuevo Cliente</a>

    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Contraseña</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($clients as $c)
            <tr>
                <td>{{ $c->name }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->password }}</td>
                <td>
                    <a href="{{ route('clients.show', $c->id) }}" class="btn btn-sm">👁</a>
                    <a href="{{ route('clients.edit', $c->id) }}" class="btn btn-sm">✏</a>
                    <form action="{{ route('clients.destroy', $c->id) }}" method="POST" style="display:inline;">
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