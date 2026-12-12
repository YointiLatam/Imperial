<!DOCTYPE html>
<html lang="es" @if (config('app.debug')) data-debug @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.iconos')
    <title>@yield('titulo', 'Panel') — Imperial</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/avisos.js'])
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
            'admin.reclamaciones' => $usuario->isAdministrador() ? 'Reclamaciones' : null,
            'admin.configuracion' => $usuario->isAdministrador() ? 'Configuración' : null,
        ]);
        // Hojas del Libro de Reclamaciones sin responder (solo las ve el administrador).
        $reclamosPendientes = $usuario->isAdministrador() ? \App\Models\Reclamacion::whereNull('respondido_at')->count() : 0;
    @endphp

    <header class="panel-header">
        <a href="{{ route('admin.inicio') }}"><img src="/images/imperial-logo.webp" alt="Imperial Parts Import SAC" width="160" height="53"></a>
    </header>
    <nav class="panel-nav" aria-label="Administración">
        <ul>
            @foreach ($enlaces as $ruta => $texto)
                <li><a href="{{ route($ruta) }}" @if (request()->routeIs($ruta)) aria-current="page" @endif>{{ $texto }}@if ($ruta === 'admin.reclamaciones' && $reclamosPendientes)<span class="nav-contador" aria-label="{{ $reclamosPendientes }} sin responder">{{ $reclamosPendientes }}</span>@endif</a></li>
            @endforeach
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            </li>
        </ul>
        <span class="panel-user" x-data x-on:perfil-actualizado.window="$el.textContent = $event.detail.nombre">{{ $usuario->nombre_completo }}</span>
    </nav>

    @yield('contenido')

    <footer class="admin-footer">
        <span>© Imperial Parts Import SAC. Todos los derechos reservados.</span>
        <span>Desarrollado por <a href="https://yointi.com/" target="_blank" rel="noopener" class="creditos-yointi"><strong>Yointi Latam</strong></a></span>
    </footer>

    @stack('scripts')
</body>
</html>
