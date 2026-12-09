{{--
    Plantilla de las páginas de error. Es independiente del resto del sitio a
    propósito: no consulta la base de datos ni el manifiesto de Vite, porque
    un 500 o un 503 pueden deberse justo a que alguno de los dos falla.
--}}
@php
    $codigo = trim($__env->yieldContent('codigo'));
    $volverAlPanel = $volverAlPanel ?? false;
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#001f3f">
    @include('partials.iconos')
    <title>@yield('titulo') — Imperial Parts Import SAC</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=ruda:400,600,700&display=swap">
    <style>
        :root { --navy: #001f3f; --orange: #fc780b; --orange-dark: #dd5200; --ink: #14253b; --muted: #a9b9cd; }
        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; }
        body {
            min-height: 100svh;
            display: flex;
            flex-direction: column;
            font-family: 'Ruda', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: #fff;
            background:
                linear-gradient(90deg, transparent calc(100% - 1px), #ffffff08 0) 0 0 / 16.666% 100%,
                radial-gradient(circle at 85% 15%, #0347bd55, transparent 45%),
                var(--navy);
        }
        header { padding: 28px 6%; }
        header img { display: block; width: 180px; height: auto; }
        main {
            flex: 1;
            display: grid;
            align-content: center;
            gap: 18px;
            width: min(760px, 88%);
            margin: 0 auto;
            padding: 24px 0 64px;
        }
        .codigo {
            margin: 0;
            font-size: clamp(96px, 20vw, 200px);
            line-height: .9;
            font-weight: 700;
            letter-spacing: -.03em;
            color: transparent;
            -webkit-text-stroke: 2px var(--orange);
        }
        h1 { margin: 0; font-size: clamp(32px, 5vw, 54px); line-height: 1.05; font-weight: 600; }
        p.mensaje { margin: 0; max-width: 560px; color: var(--muted); font-size: 18px; line-height: 1.6; }
        .acciones { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 14px; }
        .acciones a, .acciones button {
            display: inline-flex; align-items: center; justify-content: center;
            min-height: 48px; padding: 0 24px; border-radius: 6px;
            font: inherit; font-size: 16px; font-weight: 600; text-decoration: none; cursor: pointer;
            transition: background .2s, color .2s, border-color .2s;
        }
        .principal { background: var(--orange); color: var(--navy); border: 1px solid var(--orange); }
        .principal:hover { background: var(--orange-dark); border-color: var(--orange-dark); color: #fff; }
        .secundaria { background: transparent; color: #fff; border: 1px solid #ffffff66; }
        .secundaria:hover { border-color: #fff; background: #ffffff12; }
        a:focus-visible, button:focus-visible { outline: 3px solid var(--orange); outline-offset: 3px; }
        footer { padding: 20px 6%; font-size: 13px; color: #8c9bad; border-top: 1px solid #ffffff14; }
        @media (max-width: 560px) {
            header { padding: 22px 6%; }
            header img { width: 150px; }
            p.mensaje { font-size: 16px; }
            .acciones a, .acciones button { flex: 1 1 100%; }
        }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; } }
    </style>
</head>
<body>
    <header>
        <a href="/" aria-label="Imperial, inicio"><img src="/images/imperial-logo.webp" alt="Imperial Parts Import SAC" width="220" height="75"></a>
    </header>
    <main>
        <p class="codigo" aria-hidden="true">{{ $codigo }}</p>
        <h1>@yield('titulo')</h1>
        <p class="mensaje">@yield('mensaje')</p>
        <div class="acciones">
            @hasSection('acciones')
                @yield('acciones')
            @else
                @if ($volverAlPanel)
                    <a class="principal" href="/admin">Ir al panel</a>
                @else
                    <a class="principal" href="/">Ir al inicio</a>
                @endif
                <button class="secundaria" type="button" onclick="history.length > 1 ? history.back() : location.assign('/')">Volver atrás</button>
            @endif
        </div>
    </main>
    <footer>© Imperial Parts Import SAC</footer>
</body>
</html>
