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
<main>
    <section id="inicio" class="experience" aria-label="Camión y sus componentes">
        <div class="hero-sticky">
            <div class="hero-grid" aria-hidden="true"></div>
            <div id="truck-stage" class="truck-stage" role="img" aria-label="Modelo tridimensional de un Volvo FMX azul cuyas piezas se separan progresivamente al desplazarte"><div class="scene-loading"><span></span>PREPARANDO EL CAMINO</div></div>
            <div class="hero-copy">
                <h1 class="hero-phrase">Repuestos que mantienen tu flota en ruta.</h1>
                <a class="cta" href="#catalogo">Ver repuestos</a>
            </div>
            <button class="motion-control" id="motion-control" type="button" aria-pressed="false">Pausar animación</button>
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
        <img src="/images/team-banner.jpg" alt="Equipo de Imperial junto a un camión de reparto con la identidad de la empresa" width="1600" height="893" loading="lazy" decoding="async">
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
<section id="sistemas" class="systems-section" aria-labelledby="systems-title"><div class="systems-heading" data-reveal><h2 id="systems-title">Repuestos por sistema</h2></div><div class="system-panels" data-reveal><article class="system-panel"><img src="/images/catalog/placeholder.svg" alt="Repuesto de frenos" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">01</span><h3 class="system-label">Frenos</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-1" aria-label="Ver marcas y repuestos de Frenos"></button><div class="system-detail" id="system-detail-1" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Frenos</h4><dl><div><dt>WABCO</dt><dd>Compresoras, secadores de aire, válvulas de pedal de freno, válvulas relé y válvulas de 4 vías</dd></div><div><dt>Knorr Bremse</dt><dd>Compresoras y moduladores de aire</dd></div><div><dt>Yumak</dt><dd>Compresoras de aire</dd></div><div><dt>Quinelato</dt></div></dl></div></article><article class="system-panel"><img src="/images/catalog/placeholder.svg" alt="Repuesto de suspensión y dirección" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">02</span><h3 class="system-label">Suspensión y dirección</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-2" aria-label="Ver marcas y repuestos de Suspensión y dirección"></button><div class="system-detail" id="system-detail-2" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Suspensión y dirección</h4><dl><div><dt>SABO</dt><dd>Bolsas de aire</dd></div><div><dt>SEM</dt><dd>Amortiguadores de cabina y de suspensión</dd></div><div><dt>R&G Automotives</dt></div></dl></div></article><article class="system-panel"><img src="/images/catalog/placeholder.svg" alt="Repuesto de refrigeración" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">03</span><h3 class="system-label">Refrigeración</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-3" aria-label="Ver marcas y repuestos de Refrigeración"></button><div class="system-detail" id="system-detail-3" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Refrigeración</h4><dl><div><dt>BEHR</dt><dd>Radiadores e intercooler</dd></div><div><dt>Modine</dt><dd>Enfriadores de caja y de motor</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/placeholder.svg" alt="Repuesto de transmisión" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">04</span><h3 class="system-label">Transmisión</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-4" aria-label="Ver marcas y repuestos de Transmisión"></button><div class="system-detail" id="system-detail-4" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Transmisión</h4><dl><div><dt>Euroricambi</dt><dd>Engranajes, sincronizadores y piñones</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/placeholder.svg" alt="Repuesto de embrague" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">05</span><h3 class="system-label">Embrague</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-5" aria-label="Ver marcas y repuestos de Embrague"></button><div class="system-detail" id="system-detail-5" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Embrague</h4><dl><div><dt>Kongsberg</dt><dd>Servo de embrague y reparos de servo de embrague</dd></div><div><dt>Valeo</dt><dd>Servo de embrague y kit de embrague</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/placeholder.svg" alt="Repuesto de filtración" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">06</span><h3 class="system-label">Filtración</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-6" aria-label="Ver marcas y repuestos de Filtración"></button><div class="system-detail" id="system-detail-6" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Filtración</h4><dl><div><dt>Donaldson</dt><dd>Filtros de aire y combustible, separadores de líquidos, filtros de caja y corona, y filtros de urea</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/placeholder.svg" alt="Repuesto de cubos y ruedas" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">07</span><h3 class="system-label">Cubos y ruedas</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-7" aria-label="Ver marcas y repuestos de Cubos y ruedas"></button><div class="system-detail" id="system-detail-7" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Cubos y ruedas</h4><dl><div><dt>FAG</dt><dd>Rodamientos de rueda</dd></div><div><dt>KACO</dt><dd>Retenes de rueda</dd></div></dl></div></article></div></section>
    <section id="nosotros" class="about-section" aria-labelledby="about-title">
        <div class="about-content">
            <div data-reveal><h2 id="about-title">El respaldo que mueve tu flota.</h2>
            <p class="about-intro">En Imperial Parts Import S.A.C. sabemos que tu negocio no puede detenerse. Importamos y distribuimos repuestos para camiones, buses y remolques, con atención especializada para flotas, talleres y distribuidores. Te ayudamos a identificar la pieza que necesitas para que cada unidad vuelva a la ruta.</p></div>
            <div class="about-principles">
                <article class="about-principle" data-reveal><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="29" cy="35" r="23"/><circle cx="29" cy="35" r="14"/><path d="m29 35 25-25M45 9l-1 12 12-1M29 29a6 6 0 1 0 6 6"/></svg><div><h3>Visión</h3><p>Ser el referente nacional en abastecimiento de repuestos para camiones, buses y remolques, reconocidos por nuestra eficiencia logística, calidad certificada y respaldo técnico.</p></div></article>
                <article class="about-principle" data-reveal><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="25"/><path d="m45 19-8 18-18 8 8-18Z"/><circle cx="32" cy="32" r="2"/></svg><div><h3>Misión</h3><p>Importar y distribuir repuestos de alto rendimiento para transporte pesado y comercial, garantizando disponibilidad inmediata y asesoría técnica especializada para mantener la operatividad de cada flota.</p></div></article>
            </div>
        </div>
    </section>


</main>
@endsection
