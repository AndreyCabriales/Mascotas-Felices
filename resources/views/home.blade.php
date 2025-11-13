@extends('layouts.main_template')

@section('content')
<style>
  .hero {
    background: linear-gradient(90deg, var(--azul-claro), var(--lila-suave));
    color: #222;
    text-align: center;
    padding: 4rem 2rem;
    border-radius: 20px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  }

  .hero h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
  }

  .hero p {
    font-size: 1.1rem;
    max-width: 700px;
    margin: 0 auto;
  }

  .products-section {
    margin-top: 3rem;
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
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: 0.3s;
  }

  .product-card:hover {
    transform: translateY(-4px);
  }

  .product-card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }

  .product-info {
    padding: 1rem;
  }

  .product-info h3 {
    font-size: 1.2rem;
    margin-bottom: 0.5rem;
  }

  .product-info p {
    font-size: 0.9rem;
    color: #555;
  }

  .price {
    font-weight: bold;
    font-size: 1.1rem;
    margin-top: 0.5rem;
  }

  .btn-add {
    background: var(--verde-claro);
    color: #222;
    border: none;
    border-radius: 10px;
    padding: 0.5rem 1rem;
    cursor: pointer;
    margin-top: 0.7rem;
    transition: 0.3s;
    font-weight: 600;
  }

  .btn-add:hover {
    background: var(--azul-claro);
  }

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
    padding: 0.5rem 1rem;
    border-radius: 10px;
    font-weight: 500;
    cursor: pointer;
    transition: 0.3s;
  }

  .category:hover {
    background: var(--lila-suave);
  }
</style>

<div class="container">

  {{-- HERO SECTION --}}
  <section class="hero">
    <h1>🐶 Bienvenido a Mascotas Felices 🐱</h1>
    <p>Tu tienda favorita para consentir a tus mascotas. Encuentra juguetes, alimentos, accesorios y mucho más con un solo clic.</p>
    <a href="#products" class="btn" style="margin-top:1rem;">Explorar Productos</a>
  </section>

  {{-- CATEGORÍAS --}}
  <section class="categories">
    <div class="category">Alimentos</div>
    <div class="category">Juguetes</div>
    <div class="category">Accesorios</div>
    <div class="category">Higiene</div>
    <div class="category">Salud</div>
  </section>

  {{-- PRODUCTOS --}}
  <section id="products" class="products-section">
    <h2 style="text-align:center;">Nuestros Productos</h2>

    <div class="products-grid">
      @foreach($products as $p)
      <div class="product-card">
        <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://placekitten.com/400/300' }}" alt="{{ $p->nombre }}">
        <div class="product-info">
          <h3>{{ $p->name }}</h3>
          <p>{{ Str::limit($p->description, 80) }}</p>
          <p class="price">${{ number_format($p->price, 2) }}</p>
          <form action="{{ route('carrito.agregar', $p->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn-add">Agregar al carrito 🛒</button>
          </form>
        </div>
      </div>
      @endforeach
    </div>
  </section>
</div>
@endsection