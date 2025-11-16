
@extends('layouts.main_template')

@section('title', 'Método de Pago')

@section('content')
<div class="card">
    <h2>Pagar Pedido #{{ $order->id }}</h2>

    <p><strong>Total:</strong> ${{ number_format($order->total ?? 0, 2) }}</p>

    <form action="{{ route('orders.pay', $order->id) }}" method="POST">
        @csrf

        <div class="input-group">
            <label>Método de pago</label>
            @foreach($methods as $key => $label)
                <div style="margin-bottom:0.5rem;">
                    <label>
                        <input type="radio" name="payment_method" value="{{ $key }}" {{ old('payment_method') == $key ? 'checked' : '' }}>
                        {{ $label }}
                    </label>
                </div>
            @endforeach
            @error('payment_method') <div class="alert alert-error">{{ $message }}</div> @enderror
        </div>

        <div style="margin-top:1rem;">
            <button type="submit" class="btn btn-success">Confirmar pago</button>
            <a href="{{ route('orders.show', $order->id) }}" class="btn" style="margin-left:.5rem;">Cancelar</a>
        </div>
    </form>
</div>
@endsection