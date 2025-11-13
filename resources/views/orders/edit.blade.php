@extends('layouts.auth')

@section('title', 'Editar Venta')

@section('content')
<div class="card">
    <h2>✏ Editar Venta</h2>
    <form method="POST" action="{{ route('orders.update', $order->id) }}">
        @csrf
        @method('PUT')

        <div class="input-group">
            <label for="user_id">Cliente</label>
            <input type="text" id="user_id" name="user_id" value="{{ $order->user_id }}" required>
        </div>

        <div class="input-group">
            <label for="product_id">Producto</label>
            <textarea id="product_id" name="product_id" rows="3">{{ $order->product_id }}</textarea>
        </div>
        
        <div class="input-group">
            <label for="quantity">Cantidad</label>
            <input type="text" id="quantity" name="quantity" value="{{ $order->quantity }}" required>
        </div>

        <div class="input-group">
            <label for="unit_price">Precio por Unidad</label>
            <input type="number" id="unit_price" name="unit_price" min="0" value="{{ $order->unit_price }}" required>
        </div>

        <div class="input-group">
            <label for="subtotal">Total</label>
            <input type="number" id="subtotal" name="subtotal" step="0.01" value="{{ $order->subtotal }}" required>
        </div>

        <button type="submit" class="btn">Actualizar</button>
        <a href="{{ route('orders.index') }}" class="btn" style="background: var(--lila-suave)">Cancelar</a>
    </form>
</div>
@endsection
