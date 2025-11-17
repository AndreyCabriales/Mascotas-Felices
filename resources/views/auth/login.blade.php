<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Mascotas Felices</title>
    <style>
    :root {
        --color-principal: #6b5b95;
        --color-secundario: #feb236;
        --color-fondo: #fdfdfd;
        --color-texto: #333;
    }

    body {
        background: linear-gradient(135deg, var(--color-principal), var(--color-secundario));
        font-family: 'Poppins', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .auth-container {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        padding: 1rem;
    }

    .auth-card {
        background: white;
        padding: 2.5rem;
        border-radius: 16px;
        width: 100%;
        max-width: 400px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        animation: aparecer 0.5s ease-in-out;
    }

    @keyframes aparecer {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .titulo {
        text-align: center;
        font-size: 1.8rem;
        color: var(--color-principal);
        margin-bottom: 1.5rem;
    }

    .input-group {
        margin-bottom: 1rem;
    }

    .input-group label {
        display: block;
        font-weight: 600;
        color: var(--color-texto);
        margin-bottom: 0.3rem;
    }

    .input-group input {
        width: 100%;
        padding: 0.7rem;
        border: 2px solid #ddd;
        border-radius: 10px;
        outline: none;
        transition: 0.3s;
        font-size: 0.95rem;
    }

    .input-group input:focus {
        border-color: var(--color-principal);
        box-shadow: 0 0 0 3px rgba(107, 91, 149, 0.15);
    }

    .btn {
        width: 100%;
        background: var(--color-principal);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 0.8rem;
        cursor: pointer;
        font-size: 1rem;
        font-weight: 600;
        transition: 0.3s;
        margin-top: 0.5rem;
    }

    .btn:hover {
        background: var(--color-secundario);
        color: #222;
    }

    .link {
        text-align: center;
        margin-top: 1rem;
        color: #555;
        font-size: 0.9rem;
    }

    .link a {
        color: var(--color-principal);
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    .link a:hover {
        color: var(--color-secundario);
    }

    small.error {
        color: red;
        display: block;
        margin-top: 0.4rem;
    }

    /* === Añadido: estilo para el enlace de volver al inicio === */
    .back-link {
        display: inline-block;
        margin-top: 0.6rem;
        text-decoration: none;
        color: var(--color-principal);
        font-weight: 600;
        font-size: 0.95rem;
    }
    .back-link:hover {
        color: var(--color-secundario);
    }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h1 class="titulo">🐾 Iniciar Sesión</h1>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="input-group">
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" id="email" placeholder="tu@correo.com" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Opcional: recordar sesión --}}
            <div class="input-group" style="display:flex; align-items:center; gap:0.5rem;">
                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" style="margin:0; font-weight:600; color:var(--color-texto);">Recordarme</label>
            </div>

            <button type="submit" class="btn">Entrar</button>
        </form>

        <p class="link">¿No tienes cuenta?
            <a href="{{ route('register') }}">Regístrate aquí</a>
        </p>

        {{-- Añadido: enlace para volver al inicio --}}
        <p class="link">
            <a href="{{ url('/') }}" class="back-link">← Volver al inicio</a>
        </p>
    </div>
</div>

</body>
</html>
