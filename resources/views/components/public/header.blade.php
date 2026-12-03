@props(['variant' => 'landing'])
@if ($variant === 'login')
<header class="site-header login-header"><a class="brand" href="/" aria-label="Imperial, volver al inicio"><x-public.logo /></a><a class="login-back" href="/">Volver al inicio<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 6-6 6 6 6"/></svg></a></header>
@else
<header class="site-header {{ $variant === 'detail' ? 'on-light detail-header' : '' }}" id="site-header">
    <a class="brand" href="{{ $variant === 'landing' ? '' : '/' }}#inicio" aria-label="Imperial, inicio">
        <x-public.logo />
    </a>
    <div class="header-navigation">
        <nav id="main-menu" class="header-links" aria-label="Navegación principal" aria-hidden="true" inert><a href="{{ $variant === 'landing' ? '' : '/' }}#inicio">Inicio</a><a href="{{ $variant === 'landing' ? '' : '/' }}#catalogo">Catálogo</a><a href="{{ $variant === 'landing' ? '' : '/' }}#marcas">Marcas</a><a href="{{ $variant === 'landing' ? '' : '/' }}#nosotros">Nosotros</a><a href="{{ $variant === 'landing' ? '' : '/' }}#contacto">Contáctanos</a><a class="login-entry" href="/ingresar">Ingresar</a></nav>
        <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="main-menu"><span class="menu-word">MENÚ</span><span class="menu-lines" aria-hidden="true"><i></i><i></i><i></i></span></button>
    </div>
</header>
@endif
