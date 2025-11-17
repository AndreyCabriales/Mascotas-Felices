@extends('layouts.main_template')

@section('title', 'Método de Pago')

@section('content')
<div class="card" style="max-width: 600px; margin: 2rem auto; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: var(--color-principal);">💳 Método de Pago</h2>

    @if (session('success'))
        <div style="color: green; text-align: center; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('orders.pay', $order->id) }}">
        @csrf

        <div class="input-group" style="margin-bottom: 1.5rem;">
            <label for="payment_method" style="font-weight: bold; color: var(--color-texto);">Método de Pago</label>
            <select id="payment_method" name="payment_method" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 8px;">
                <option value="">Seleccione un método</option>
                @foreach ($methods as $key => $method)
                    <option value="{{ $key }}">{{ $method }}</option>
                @endforeach
            </select>
            @error('payment_method') 
                <div class="alert alert-error">{{ $message }}</div> 
            @enderror
        </div>

        <div style="margin-top:1rem;">
            <button type="submit" class="btn btn-success">Confirmar pago</button>
            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn" style="margin-left:.5rem;">Cancelar</a>
        </div>
    </form>
</div>
@endsection