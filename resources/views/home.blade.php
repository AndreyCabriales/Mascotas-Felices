@extends('layouts.main_template')

@section('title', 'Inicio')

@section('content')
<style>
  :root {
    --azul-claro: #8ecae6;
    --lila-suave: #bdb2ff;
    --verde-claro: #caffbf;
    --blanco: #ffffff;
    --gris-suave: #f8f9fa;
    --sombra: rgba(0, 0, 0, 0.1);
  }

  .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
  }

  /* ===== HERO ===== */
  .hero {
    background: linear-gradient(90deg, var(--azul-claro), var(--lila-suave));
    color: #222;
    text-align: center;
    padding: 4rem 2rem;
    border-radius: 20px;
    box-shadow: 0 5px 15px var(--sombra);
    margin-bottom: 3rem;
    position: relative;
    overflow: hidden;
  }

  .hero h1 {
    font-size: 2.8rem;
    margin-bottom: 1rem;
  }

  .hero p {
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
  }

  .btn-hero {
    display: inline-block;
    background: #fff;
    color: #222;
    font-weight: 600;
    border-radius: 12px;
    padding: 0.8rem 1.5rem;
    margin-top: 1.5rem;
    box-shadow: 0 3px 8px var(--sombra);
    transition: 0.3s ease;
  }

  .btn-hero:hover {
    background: var(--verde-claro);
    transform: translateY(-3px);
  }

  /* ===== CATEGORÍAS ===== */
  .categories {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin-top: 2rem;
  }

  .category {
    background: var(--verde-claro);
    color: #222;
    padding: 0.6rem 1.3rem;
    border-radius: 12px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 3px 6px var(--sombra);
  }

  .category:hover {
    background: var(--lila-suave);
    transform: scale(1.05);
  }

  /* ===== PRODUCTOS ===== */
  .products-section {
    margin-top: 4rem;
  }

  .products-section h2 {
    text-align: center;
    font-size: 2rem;
    color: #333;
  }

  .products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-top: 2rem;
  }

  .product-card {
    background: var(--blanco);
    border-radius: 16px;
    box-shadow: 0 5px 10px var(--sombra);
    overflow: hidden;
    transition: 0.3s;
  }

  .product-card:hover {
    transform: translateY(-5px);
  }

  .product-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
  }

  .product-info {
    padding: 1rem;
  }

  .product-info h3 {
    font-size: 1.2rem;
    margin-bottom: 0.4rem;
    color: #222;
  }

  .product-info p {
    font-size: 0.95rem;
    color: #555;
    line-height: 1.3rem;
  }

  .price {
    font-weight: bold;
    font-size: 1.1rem;
    color: #333;
    margin-top: 0.7rem;
  }

  .btn-add {
    background: var(--azul-claro);
    color: #222;
    border: none;
    border-radius: 10px;
    padding: 0.6rem 1rem;
    cursor: pointer;
    margin-top: 0.8rem;
    transition: 0.3s;
    font-weight: 600;
    width: 100%;
  }

  .btn-add:hover {
    background: var(--verde-claro);
  }

</style>

<div class="container">

  {{-- HERO SECTION --}}
  <section class="hero">
    <h1>🐾 Bienvenido a Mascotas Felices 🐾</h1>
    <p>La tienda ideal para cuidar, alimentar y consentir a tus mascotas.  
    Productos seleccionados con amor, calidad y los mejores precios.</p>
    <a href="#products" class="btn-hero">Explorar Productos</a>
  </section>

  {{-- CATEGORÍAS --}}
  <section class="categories">
    <div class="category">Alimentos</div>
    <div class="category">Juguetes</div>
    <div class="category">Accesorios</div>
    <div class="category">Higiene</div>
    <div class="category">Salud</div>
  </section>

  {{-- SECCIÓN DE PRODUCTOS --}}
<section id="products" class="products-section" style="margin-top: 3rem;">
    <h2 style="text-align:center; font-size:2rem; color:#333;">Nuestros Productos</h2>

    <div class="products-grid">
        @forelse($products as $p)
            <div class="product-card">
                <div class="img-container">
                    <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://placedog.net/500/350?random='.rand(1,9999) }}"
                         alt="{{ $p->name }}">
                </div>

                <div class="product-info">
                    <h3>{{ $p->name }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($p->description, 80) }}</p>
                    <p class="price">${{ number_format($p->price, 2) }}</p>

                    <form action="{{ route('carrito.agregar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $p->id }}">
                        <button type="submit" class="btn-add">Agregar al carrito 🛒</button>
                    </form>
                </div>
            </div>
        @empty
            <p style="text-align:center; grid-column: 1 / -1;">No hay productos disponibles 🐾</p>
        @endforelse
    </div>
</section>

{{-- ESTILOS COMPLETOS PARA LAS CARDS --}}
<style>
    .products-grid {
        margin-top: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 2rem;
        padding: 0 1rem;
    }

    .product-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        position: relative;
    }

    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.25);
    }

    .img-container {
        width: 100%;
        height: 200px;
        overflow: hidden;
    }

    .img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .product-card:hover img {
        transform: scale(1.1);
    }

    .product-info {
        padding: 1.2rem;
        text-align: center;
    }

    .product-info h3 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .product-info p {
        font-size: 0.9rem;
        color: #555;
    }

    .price {
        font-weight: bold;
        font-size: 1.1rem;
        margin: 0.8rem 0;
        color: #28a745;
    }

    .btn-add {
        background: #ff7f50;
        color: #fff;
        border: none;
        padding: 10px 15px;
        border-radius: 10px;
        cursor: pointer;
        transition: background 0.3s ease, transform 0.2s ease;
    }

    .btn-add:hover {
        background: #ff5722;
        transform: scale(1.05);
    }
</style>
@endsection
