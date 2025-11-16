@extends('layouts.main_template')

@section('title', 'Detalle del Pedido')

@section('content')
<div class="card">
    <h2>Pedido #{{ $order->id }}</h2>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>

        {{-- Botón de seguimiento visible sólo cuando ya está pagado --}}
        @if($order->status === 'Pagado' || in_array($order->status, ['Enviado','En camino','Entregado']))
            <div style="margin-top: 1rem; text-align: center;">
                <a href="{{ route('orders.track', $order->id) }}"
                   class="btn btn-primary"
                   style="background-color:#5A3E9E; color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">
                    📦 Ver detalles del envío
                </a>
            </div>
        @endif
    @endif

    <p><strong>Cliente:</strong> {{ $order->user->name ?? '—' }}</p>
    <p><strong>Estado:</strong> {{ $order->status ?? 'Pendiente' }}</p>
    <p><strong>Método de pago:</strong> {{ $order->payment_method ?? 'No seleccionado' }}</p>
    <p><strong>Total:</strong> ${{ number_format($order->total ?? 0, 2) }}</p>

    <h4>Productos</h4>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items ?? [] as $item)
                <tr>
                    <td>{{ $item->product->name ?? $item->name }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Si no tiene método de pago aún --}}
    @if(!$order->payment_method)
        <a href="{{ route('orders.payment', $order->id) }}" class="btn">Seleccionar método de pago</a>
    @endif

    {{-- Información de seguimiento --}}
    @if(in_array($order->status, ['Enviado', 'En camino', 'Entregado']))
        <div style="margin-top: 1rem;">
            <h4>Seguimiento</h4>
            <p><strong>Estado:</strong> {{ $order->status }}</p>
            @if($order->tracking_number)
                <p><strong>Tracking:</strong> {{ $order->tracking_number }}</p>
            @endif
        </div>
    @endif
</div>
@endsection
