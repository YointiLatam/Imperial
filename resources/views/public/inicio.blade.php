@extends('layouts.public', ['publicVariant' => 'landing'])
@section('title', 'Imperial Parts Import SAC')
@section('description', 'Imperial Parts Import SAC: repuestos para camiones y transporte pesado. Busca por pieza, código, OEM, sistema o marca y consulta por WhatsApp.')
@section('body-class', '')
@section('canonical', url('/'))
@push('structured-data')
    <x-json-ld :datos="$datosEstructurados" />
@endpush
@section('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endsection
@section('content')
@inject('settings', \App\Support\SiteSettings::class)
@php($whatsappNumero = preg_replace('/\D/', '', $settings->get('whatsapp') ?? ''))
<main>
    <section id="inicio" class="experience" aria-label="Portada">
        <div class="hero-sticky">
            @if ($carrusel->isNotEmpty())
                {{-- Solo se descarga la primera foto; las demás, cuando les toca (data-src). --}}
                <div class="hero-carrusel" aria-hidden="true">
                    @foreach ($carrusel as $foto)
                        <img @class(["hero-slide", "is-active" => $loop->first]) @if ($loop->first) src="{{ $foto->url }}" fetchpriority="high" @else data-src="{{ $foto->url }}" @endif alt="" decoding="async">
                    @endforeach
                </div>
            @endif
            <div class="hero-grid" aria-hidden="true"></div>
            <div class="hero-copy">
                <p class="hero-kicker">Importadores de repuestos para transporte pesado</p>
                <h1 class="hero-phrase">Repuestos que mantienen <br class="hero-salto">tu flota en ruta.</h1>
                <p class="hero-sub">Volvo, Scania y Mercedes-Benz. Frenos, suspensión, refrigeración y más, con atención para flotas y talleres.</p>
                <div class="hero-acciones">
                    <a class="cta" href="#catalogo">Ver repuestos <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></a>
                    @if ($whatsappNumero !== '')
                        <a class="hero-secundario" href="https://wa.me/{{ $whatsappNumero }}?text={{ rawurlencode('Hola, quisiera cotizar repuestos') }}" target="_blank" rel="noopener noreferrer"><img src="/images/brands/whatsapp.svg" width="20" height="20" alt="">Cotizar por WhatsApp</a>
                    @else
                        <a class="hero-secundario" href="#contacto">Contáctanos</a>
                    @endif
                </div>
            </div>
            @if ($carrusel->count() > 1)
                <div class="hero-controles">
                    <button type="button" class="hero-flecha" data-hero="anterior" aria-label="Imagen anterior"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <div class="hero-puntos" role="group" aria-label="Imágenes de la portada">
                        @foreach ($carrusel as $foto)
                            <button type="button" data-slide="{{ $loop->index }}" aria-label="Mostrar imagen {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"></button>
                        @endforeach
                    </div>
                    <button type="button" class="hero-flecha" data-hero="siguiente" aria-label="Imagen siguiente"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg></button>
                    <button type="button" class="hero-pausa" id="hero-pausa" aria-label="Pausar carrusel" aria-pressed="false"><svg class="icono-pausa" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5v14M15 5v14"/></svg><svg class="icono-play" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5l11 7-11 7Z"/></svg></button>
                </div>
            @endif
        </div>
    </section>
    <section id="catalogo" class="catalogue" aria-labelledby="catalogue-title">
        <div class="catalogue-heading"><h2 id="catalogue-title">Encuentra tu repuesto</h2></div>
        <livewire:public.catalogo />
        @if ($novedades->isNotEmpty())
            <h2 class="novelties-title">Novedades para tu flota</h2>
            <div class="product-grid">
                @foreach ($novedades as $producto)
                    <x-producto-card :producto="$producto->paraVista()" />
                @endforeach
            </div>
        @endif
    </section>

    <section class="team-banner" aria-label="Equipo de Imperial Parts Import SAC">
        <img src="/images/team-banner.webp" alt="Equipo de Imperial junto a un camión de reparto con la identidad de la empresa" width="1400" height="781" loading="lazy" decoding="async">
        <div class="importamos" data-reveal>
            <h2 class="importamos-titulo">Importamos y <span>distribuimos</span></h2>
            <p class="importamos-texto">marcas de repuestos para camiones y buses - vehículos de carga pesada</p>
            <ul class="importamos-marcas" aria-label="Marcas de vehículos">
                <li><img src="/images/marcas-vehiculos/volvo.webp" alt="Volvo" width="443" height="69" loading="lazy" decoding="async"></li>
                <li><img src="/images/marcas-vehiculos/scania.webp" alt="Scania" width="365" height="221" loading="lazy" decoding="async"></li>
                <li><img src="/images/marcas-vehiculos/mercedes.webp" alt="Mercedes-Benz" width="477" height="143" loading="lazy" decoding="async"></li>
            </ul>
        </div>
    </section>
    @if ($marcas->isNotEmpty())
        <section id="marcas" class="brands-section" aria-labelledby="brands-title">
            <div class="brands-heading" data-reveal><h2 id="brands-title">Marcas para cada ruta</h2></div>
            <div class="brand-roster">
                @foreach ($marcas as $marca)
                    <img src="{{ $marca->logo_url }}" alt="{{ $marca->nombre }}" width="180" height="70" loading="lazy">
                @endforeach
            </div>
        </section>
    @else
        {{-- El menú y el desplazamiento usan esta sección aunque no haya marcas. --}}
        <section id="marcas"></section>
    @endif
    <section id="sistemas" class="systems-section" aria-labelledby="systems-title">
        <div class="systems-heading" data-reveal><h2 id="systems-title">Repuestos por sistema</h2></div>
        <div class="system-panels" data-reveal>
            @foreach ($sistemasDestacados as $panel)
                @php($numero = $loop->iteration)
                <article @class(['system-panel', 'sin-foto' => ! $panel['imagen']])>
                    @if ($panel['imagen'])
                        <img src="{{ $panel['imagen'] }}" style="object-position: {{ $panel['enfoque'] }}" alt="Repuestos de {{ mb_strtolower($panel['titulo']) }}" width="700" height="700" loading="lazy" decoding="async">
                    @endif
                    <span class="system-number" aria-hidden="true">{{ str_pad($numero, 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="system-label">{{ $panel['titulo'] }}</h3>
                    <button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-{{ $numero }}" aria-label="Ver marcas y repuestos de {{ $panel['titulo'] }}"></button>
                    <div class="system-detail" id="system-detail-{{ $numero }}" hidden>
                        <span class="system-detail-kicker">REPUESTOS POR SISTEMA</span>
                        <h4>{{ $panel['titulo'] }}</h4>
                        @if ($panel['marcas'])
                            <dl>
                                @foreach ($panel['marcas'] as $marca => $suministra)
                                    <div><dt>{{ $marca }}</dt>@if ($suministra)<dd>{{ $suministra }}</dd>@endif</div>
                                @endforeach
                            </dl>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <section id="nosotros" class="about-section" aria-labelledby="about-title">
        <div class="about-content">
            <div data-reveal><h2 id="about-title">El respaldo que mueve tu flota.</h2>
            <p class="about-intro">En Imperial Parts Import S.A.C. sabemos que tu negocio no puede detenerse. Importamos y distribuimos repuestos para camiones, buses y remolques, con atención especializada para flotas, talleres y distribuidores. Te ayudamos a identificar la pieza que necesitas para que cada unidad vuelva a la ruta.</p></div>
            <div class="about-principles about-tarjetas">
                <article class="about-tarjeta" tabindex="0" data-reveal>
                    <div class="about-tarjeta-giro">
                        <div class="about-tarjeta-frente"><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="29" cy="35" r="23"/><circle cx="29" cy="35" r="14"/><path d="m29 35 25-25M45 9l-1 12 12-1M29 29a6 6 0 1 0 6 6"/></svg><h3>Visión</h3><span class="about-tarjeta-pista" aria-hidden="true"><span class="con-mouse">Pasa el cursor para leer</span><span class="con-toque">Toca para leer</span></span></div>
                        <div class="about-tarjeta-dorso"><span class="about-tarjeta-titulo" aria-hidden="true">Visión</span><p>Ser el referente nacional en abastecimiento de repuestos para camiones, buses y remolques, reconocidos por nuestra eficiencia logística, calidad certificada y respaldo técnico.</p></div>
                    </div>
                </article>
                <article class="about-tarjeta" tabindex="0" data-reveal>
                    <div class="about-tarjeta-giro">
                        <div class="about-tarjeta-frente"><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="25"/><path d="m45 19-8 18-18 8 8-18Z"/><circle cx="32" cy="32" r="2"/></svg><h3>Misión</h3><span class="about-tarjeta-pista" aria-hidden="true"><span class="con-mouse">Pasa el cursor para leer</span><span class="con-toque">Toca para leer</span></span></div>
                        <div class="about-tarjeta-dorso"><span class="about-tarjeta-titulo" aria-hidden="true">Misión</span><p>Importar y distribuir repuestos de alto rendimiento para transporte pesado y comercial, garantizando disponibilidad inmediata y asesoría técnica especializada para mantener la operatividad de cada flota.</p></div>
                    </div>
                </article>
            </div>
        </div>
    </section>


</main>
@endsection
