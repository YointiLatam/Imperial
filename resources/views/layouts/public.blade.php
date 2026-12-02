<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Imperial Parts Import SAC')</title>
    @hasSection('descripcion')
        <meta name="description" content="@yield('descripcion')">
    @endif
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-marino antialiased">
    <x-public.header />

    <main>
        @yield('contenido')
    </main>

    <x-public.footer />

    {{-- El detalle de producto pasa su propio mensaje en la variable $whatsappMensaje. --}}
    <x-public.whatsapp :mensaje="$whatsappMensaje ?? null" />
</body>
</html>
