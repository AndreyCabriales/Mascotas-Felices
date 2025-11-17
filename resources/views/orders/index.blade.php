@extends('layouts.auth')

@section('title', 'Gestión de Ventas')

@section('content')
<div class="card">
    <h2>Gestión de Ventas</h2>
    <a href="{{ route('admin.orders.create') }}" class="btn mb-3">➕ Nueva Venta</a>

    <table class="table">
        <thead>
            <tr>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio por Unidad</th>
                <th>Total</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $o)
            <tr>
                <td>{{ $o->user_id }}</td>
                <td>{{ $o->product_id }}</td>
                <td>${{ number_format($o->quantity, 2) }}</td>
                <td>${{ number_format($o->unit_price, 2) }}</td>
                <td>${{ number_format($o->subtotal, 2) }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $o->id) }}" class="btn btn-sm">👁</a>
                    <a href="{{ route('admin.orders.edit', $o->id) }}" class="btn btn-sm">✏</a>
                    <form action="{{ route('admin.orders.destroy', $o->id) }}" method="POST" style="display:inline;">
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