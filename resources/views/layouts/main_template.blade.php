<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mascotas Felices')</title>
    @vite(['resources/css/style.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>

    <!-- HEADER -->
    <header class="header">
        <div class="logo">
            <img src="{{ asset('img/logo.png') }}" alt="Mascotas Felices">
            <h1>Mascotas Felices</h1>
        </div>

        <nav class="navbar">
            <ul>
                <li><a href="{{ route('home') }}">Inicio</a></li>
                <li><a href="{{ route('products.index') }}">Productos</a></li>
                <li><a href="{{ route('carrito.index') }}">Carrito 🛒</a></li>
                @auth
                    <li><a href="{{ route('perfil') }}">Mi cuenta</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-btn">Cerrar sesión</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
                @endauth
            </ul>
        </nav>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>© 2025 Mascotas Felices - Todos los derechos reservados 🐾</p>
    </footer>

    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
