<!DOCTYPE html>
<html lang="es" @if (config('app.debug')) data-debug @endif>
<head>
    @php
        $titulo = trim($__env->yieldContent('title', 'Imperial Parts Import SAC'));
        $descripcion = trim($__env->yieldContent('description', 'Imperial Parts Import SAC. Repuestos para transporte pesado.'));
        // Sin parámetros de búsqueda: el catálogo filtrado no es otra página.
        $canonica = trim($__env->yieldContent('canonical', url()->current()));
        $imagenCompartir = trim($__env->yieldContent('og-image', asset('images/og-imperial.jpg')));
        // Los @section en línea ya llegan escapados; por eso abajo se imprimen con {!! !!}.
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#001f3f">
    @include('partials.iconos')
    <meta name="description" content="{!! $descripcion !!}">
    @hasSection('robots')
        <meta name="robots" content="@yield('robots')">
    @endif
    <link rel="canonical" href="{!! $canonica !!}">
    <title>{!! $titulo !!}</title>

    {{-- Vista previa al compartir el enlace (WhatsApp, Facebook, X...). --}}
    <meta property="og:site_name" content="Imperial Parts Import SAC">
    <meta property="og:locale" content="es_PE">
    <meta property="og:type" content="@yield('og-type', 'website')">
    <meta property="og:title" content="{!! $titulo !!}">
    <meta property="og:description" content="{!! $descripcion !!}">
    <meta property="og:url" content="{!! $canonica !!}">
    <meta property="og:image" content="{!! $imagenCompartir !!}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{!! $titulo !!}">
    <meta name="twitter:description" content="{!! $descripcion !!}">
    <meta name="twitter:image" content="{!! $imagenCompartir !!}">

    @fonts
    @yield('head')
    @stack('structured-data')
</head>
<body class="@yield('body-class')">
<x-public.header :variant="$publicVariant ?? 'landing'" />
@yield('content')
<x-public.footer :variant="$publicVariant ?? 'landing'" />
<x-public.whatsapp :mensaje="$whatsappMensaje ?? null" />
</body>
</html>
