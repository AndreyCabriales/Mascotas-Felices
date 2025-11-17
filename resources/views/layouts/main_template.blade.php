<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Título dinámico --}}
    <title>@yield('title', 'Mascotas Felices')</title>

    {{-- Archivos compilados por Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Estilos adicionales --}}
    @stack('styles')

    <style>
        :root {
            --color-principal: #6b5b95;
            --color-secundario: #feb236;
            --color-fondo: #fdfdfd;
            --color-texto: #333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--color-fondo);
            margin: 0;
            padding: 0;
            color: var(--color-texto);
        }

        /* Header */
        .header {
            background: var(--color-principal);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .logo img {
            height: 50px;
            border-radius: 10px;
        }

        .logo h1 {
            font-size: 1.5rem;
            margin: 0;
            color: #fff;
            font-weight: 600;
        }

        /* Navbar */
        .navbar ul {
            list-style: none;
            display: flex;
            gap: 1.2rem;
            margin: 0;
            padding: 0;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 6px 12px;
            border-radius: 6px;
        }

        .navbar a:hover {
            background: var(--color-secundario);
            color: #222;
        }

        /* Botón cerrar sesión */
        .logout-btn {
            background: transparent;
            border: 2px solid #fff;
            color: #fff;
            border-radius: 6px;
            padding: 6px 12px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #fff;
            color: var(--color-principal);
        }

        /* Contenido principal */
        .main-content {
            padding: 2rem;
            min-height: 70vh;
        }

        /* Footer */
        .footer {
            background: var(--color-principal);
            color: #fff;
            text-align: center;
            padding: 1rem 0;
            font-size: 0.9rem;
            border-top: 3px solid var(--color-secundario);
        }
    </style>
</head>

<body>
    <!-- HEADER -->
    <header class="header">
        <div class="logo">
            <h1>Mascotas Felices</h1>
        </div>

       <nav class="navbar">
    <ul>
        <li><a href="{{ route('home') }}">Inicio</a></li>
        <li><a href="{{ route('carrito.agregando') }}">Productos</a></li>
        <li><a href="{{ route('carrito.index') }}">Carrito 🛒</a></li>

        @auth
            {{-- 🔥 Nuevo enlace Mi Perfil --}}
            <li><a href="{{ route('profile.edit') }}">Mi Perfil</a></li>

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Cerrar sesión</button>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
            <li><a href="{{ route('register') }}">Registrar</a></li>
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
        <p>© {{ date('Y') }} Mascotas Felices — Todos los derechos reservados 🐾</p>
    </footer>

    {{-- Scripts adicionales --}}
    @stack('scripts')
</body>
</html>
