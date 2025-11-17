@extends('layouts.main_template')

@section('title', 'Detalles de la Orden')

@section('content')
<div class="card" style="max-width: 800px; margin: 2rem auto; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);">
    <h2 style="text-align: center; color: var(--color-principal);">📦 Detalles de la Orden</h2>

    <p><strong>Cliente:</strong> {{ $order->user->name }}</p>
    <p><strong>Total:</strong> ${{ number_format($order->total, 2) }}</p>
    <p><strong>Estado:</strong> {{ $order->status }}</p>
    <p><strong>Método de Pago:</strong> {{ $order->payment_method ?? 'No especificado' }}</p>

    <h3>Productos</h3>
    <ul>
        @foreach ($order->items as $item)
            <li>
                {{ $item->product->name }} - {{ $item->quantity }} x ${{ number_format($item->price, 2) }}
            </li>
        @endforeach
    </ul>

    <a href="{{ route('admin.orders.index') }}" class="btn">Volver a la lista</a>
</div>
@endsection