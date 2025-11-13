@extends('layouts.main_template')

@section('title', 'Carrito de Compras')

@section('content')
<style>
  .search-bar {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
  }

  .search-bar input {
    width: 50%;
    padding: 0.6rem;
    border-radius: 10px;
    border: 1px solid #ccc;
  }

  .search-bar button {
    background: var(--verde-claro);
    border: none;
    border-radius: 10px;
    padding: 0.6rem 1.2rem;
    margin-left: 0.5rem;
    cursor: pointer;
    font-weight: 600;
    transition: 0.3s;
  }

  .search-bar button:hover {
    background: var(--azul-claro);
  }

  .product-card {
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    overflow: hidden;
    transition: transform 0.2s;
  }

  .product-card:hover {
    transform: translateY(-4px);
  }

  .product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }

  .product-card .card-body {
    padding: 1rem;
    text-align: center;
  }

  .btn-details {
    background: var(--azul-claro);
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
    cursor: pointer;
    transition: background 0.3s;
  }

  .btn-details:hover {
    background: var(--verde-claro);
    color: #222;
  }

  h2 {
    text-align: center;
    margin-bottom: 1.5rem;
  }
</style>

<div class="container mt-4">
    <h2>🛍️ Catálogo de Productos</h2>

    {{-- 🔍 Barra de búsqueda --}}
    <form method="GET" class="search-bar">
        <input type="text" name="buscar" placeholder="Buscar productos..." value="{{ request('buscar') }}">
        <button type="submit">Buscar</button>
    </form>

    {{-- 🧩 Grid de productos --}}
    <div class="row">
        @forelse($products as $p)
            <div class="col-md-3 mb-4">
                <div class="product-card">
                    <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://placekitten.com/400/300' }}" alt="{{ $p->name }}">
                    <div class="card-body">
                        <h5>{{ $p->name }}</h5>
                        <p>{{ Str::limit($p->description, 60) }}</p>
                        <p class="fw-bold text-primary">${{ number_format($p->price, 2) }}</p>

                        {{-- Botón Detalles o Agregar --}}
                        <form action="{{ route('carrito.agregar') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p->id }}">
                            <button type="submit" class="btn-details">Agregar al carrito 🛒</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>No se encontraron productos 😿</p>
            </div>
        @endforelse
    </div>

    {!-- muestra botón de ir a checkout si hay items en session --}}
    @if(session('cart') && count(session('cart')) > 0)
        <div style="text-align:right; margin-top:1rem;">
            <form action="{{ route('carrito.checkout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success">Proceder a pagar</button>
            </form>
        </div>
    @endif
</div>
@endsection
