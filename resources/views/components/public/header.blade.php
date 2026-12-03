@props(['variant' => 'landing'])

@php
    // Las anclas apuntan al inicio, para que el menú funcione también desde otras páginas.
    $base = $variant === 'landing' ? '' : '/';
    $enlaces = [
        'Inicio' => 'inicio',
        'Catálogo' => 'catalogo',
        'Marcas' => 'marcas',
        'Nosotros' => 'nosotros',
        'Contáctanos' => 'contacto',
    ];
@endphp

<header class="site-header {{ $variant === 'landing' ? '' : 'on-light' }} {{ $variant === 'detail' ? 'detail-header' : '' }}" id="site-header">
    <a class="brand" href="{{ $base }}#inicio" aria-label="Imperial, inicio">
        <x-public.logo />
    </a>
    <div class="header-navigation">
        <nav id="main-menu" class="header-links" aria-label="Navegación principal">
            @foreach ($enlaces as $texto => $id)
                <a href="{{ $base }}#{{ $id }}">{{ $texto }}</a>
            @endforeach
            <a class="login-entry" href="{{ route('login') }}">Ingresar</a>
        </nav>
        <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-menu">
            <span class="menu-lines" aria-hidden="true"><i></i><i></i><i></i></span>
        </button>
    </div>
</header>
