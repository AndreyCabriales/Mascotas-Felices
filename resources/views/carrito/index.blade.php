@extends('layouts.main_template')

@section('content')
<div class="container mt-4">
    <h2 class="text-center text-primary mb-4">Catálogo de Productos</h2>

    <form method="GET" class="mb-4 d-flex justify-content-center">
        <input type="text" name="buscar" class="form-control w-50" placeholder="Buscar productos...">
        <button class="btn btn-primary ms-2">Buscar</button>
    </form>

    <div class="row">
        @foreach($products as $producto)
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <img src="{{ $producto->image }}" class="card-img-top" alt="{{ $producto->nombre }}">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $producto->nombre }}</h5>
                    <p class="text-muted">{{ Str::limit($producto->descripcion, 60) }}</p>
                    <p class="fw-bold text-primary">${{ $producto->precio }}</p>
                    <a href="{{ route('carritos.show', $producto->id) }}" class="btn btn-outline-success btn-sm">Detalles</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection