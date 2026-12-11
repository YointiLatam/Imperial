<!DOCTYPE html>
<html lang="es" @if (config('app.debug')) data-debug @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.iconos')
    <title>@yield('titulo', 'Panel') — Imperial</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/avisos.js', 'resources/js/cerrar-sesion.js'])
</head>
<body class="admin-page @yield('clase_pagina')">
    @php
        $usuario = auth()->user();
        $enlaces = array_filter([
            'admin.inicio' => 'Inicio',
            'admin.perfil' => 'Mi perfil',
            'admin.usuarios' => $usuario->isAdministrador() ? 'Usuarios' : null,
            'admin.marcas' => 'Marcas',
            'admin.productos' => 'Productos',
            'admin.carrusel' => $usuario->isAdministrador() ? 'Carrusel' : null,
            'admin.configuracion' => $usuario->isAdministrador() ? 'Configuración' : null,
        ]);
    @endphp

    <header class="panel-header">
        <a href="{{ route('admin.inicio') }}"><img src="/images/imperial-logo.webp" alt="Imperial Parts Import SAC" width="160" height="53"></a>
    </header>
    <nav class="panel-nav" aria-label="Administración">
        <ul>
            @foreach ($enlaces as $ruta => $texto)
                <li><a href="{{ route($ruta) }}" @if (request()->routeIs($ruta)) aria-current="page" @endif>{{ $texto }}</a></li>
            @endforeach
            <li>
                <button type="button" data-cerrar-sesion aria-haspopup="dialog">Cerrar sesión</button>
            </li>
        </ul>
        <span class="panel-user" x-data x-on:perfil-actualizado.window="$el.textContent = $event.detail.nombre">{{ $usuario->nombre_completo }}</span>
    </nav>

    @yield('contenido')

    <dialog id="confirmar-cierre" class="user-dialog user-delete-dialog" aria-labelledby="confirmar-cierre-titulo">
        <h2 id="confirmar-cierre-titulo">Cerrar sesión</h2>
        <p>¿Seguro que quieres salir del panel?</p>
        <form method="POST" action="{{ route('logout') }}" class="user-dialog-actions">
            @csrf
            <button type="button" class="profile-secondary" data-cancelar>Cancelar</button>
            <button type="submit" class="user-delete-confirm" autofocus>Cerrar sesión</button>
        </form>
    </dialog>

    <footer class="admin-footer">
        <span>© Imperial Parts Import SAC. Todos los derechos reservados.</span>
        <span>Desarrollado por <a href="https://yointi.com/" target="_blank" rel="noopener" class="creditos-yointi"><strong>Yointi Latam</strong></a></span>
    </footer>

    @stack('scripts')
</body>
</html>
