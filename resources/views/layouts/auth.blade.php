<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mascotas Felices')</title>
    @vite(['resources/css/style.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Navbar superior -->
    <nav class="navbar">
        <div class="nav-left">
            <h1 class="logo">🐾 Mascotas Felices</h1>
        </div>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}">Inicio</a></li>
            <li><a href="{{ route('products.index') }}">Productos</a></li>
            <li><a href="{{ route('users.index') }}">Clientes</a></li>
            <li><a href="{{ route('providers.index') }}">Proveedores</a></li>
            <li><a href="{{ route('orders.index') }}">Ventas</a></li>
            <li><a href="{{ route('reports.index') }}">Reportes</a></li>
        </ul>
        <div class="nav-right">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Salir</button>
            </form>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="container">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>© 2025 Mascotas Felices — Sistema de Gestión Multiplataforma</p>
    </footer>
</body>
</html>