@extends('layouts.main_template')

@section('content')
<div class="container text-center">
    <h2>Pago del pedido #{{ $order->id }}</h2>
    <p>Total a pagar: <strong>${{ number_format($order->total, 2) }}</strong></p>

    <form method="POST" action="{{ route('orders.pay', $order->id) }}">
        @csrf
        <div class="mb-3">
            <label for="payment_method">Selecciona método de pago:</label>
            <select name="payment_method" id="payment_method" class="form-select text-center">
                @foreach($methods as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Confirmar pago</button>
    </form>
</div>
@endsection
