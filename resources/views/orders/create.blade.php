@extends('layouts.auth')

@section('title', 'Agregar Venta')

@section('content')
<div class="card">
    <h2>➕ Agregar Venta</h2>
    <form method="POST" action="{{ route('orders.store') }}">
        @csrf

        <div class="input-group">
            <label for="user_id">Cliente</label>
            <select id="user_id" name="user_id" required>
                <option value="">Selecciona un cliente</option>
                    @foreach ($clients as $c)
                        <option value="{{ $c->id }}" {{ old('provider_id', $c->user_id ?? '') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="input-group">
            <label for="product_id">Producto</label>
            <select id="product_id" name="product_id" required>
                <option value="">Selecciona un producto</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" {{ old('product_id', $p->provider_id ?? '') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="input-group">
            <label for="quantity">Cantidad</label>
            <input type="number" id="quantity" name="quantity" required>
        </div>

        <div class="input-group">
            <label for="unit_price">Precio por Unidad</label>
            <input type="number" id="unit_price" name="unit_price" min="0" required>
        </div>

        <div class="input-group">
            <label for="subtotal">Total</label>
            <input type="number" id="subtotal" name="subtotal" required>
        </div>

        <button type="submit" class="btn">Guardar</button>
        <a href="{{ route('orders.index') }}" class="btn" style="background: var(--lila-suave)">Cancelar</a>
    </form>
</div>
@endsection