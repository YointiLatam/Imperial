{{-- Layout básico del panel: el estilo final se hace en la tarjeta F6. --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Panel') - Imperial Parts Import SAC</title>
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('admin.inicio') }}">Inicio</a>
            <span>{{ auth()->user()->nombre_completo }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        </nav>
    </header>

    <main>
        @yield('contenido')
    </main>
</body>
</html>
