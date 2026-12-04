<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#001f3f">
    <meta name="description" content="@yield('description', 'Imperial Parts Import SAC. Repuestos para transporte pesado.')">
    <title>@yield('title', 'Imperial Parts Import SAC')</title>
    @fonts
    @yield('head')
</head>
<body class="@yield('body-class')">
<x-public.header :variant="$publicVariant ?? 'landing'" />
@yield('content')
<x-public.footer :variant="$publicVariant ?? 'landing'" />
<x-public.whatsapp :mensaje="$whatsappMensaje ?? null" />
</body>
</html>
