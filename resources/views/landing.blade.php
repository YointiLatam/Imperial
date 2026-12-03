@extends('layouts.public', ['publicVariant' => 'landing'])
@section('title', 'Imperial — La fuerza está en cada pieza')
@section('body-class', '')
@section('head')
<link rel="preload" href="{{ Vite::asset('resources/fonts/barlow-condensed-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/barlow-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@endsection
@section('content')
<main>
    <section id="inicio" class="experience" aria-label="Camión y sus componentes">
        <div class="hero-sticky">
            <div class="hero-grid" aria-hidden="true"></div>
            <div id="truck-stage" class="truck-stage" role="img" aria-label="Modelo tridimensional de un Volvo FMX azul cuyas piezas se separan progresivamente al desplazarte"><div class="scene-loading"><span></span>PREPARANDO EL CAMINO</div></div>
            <div class="hero-copy">
                <p class="eyebrow"><span></span> HECHOS PARA SEGUIR</p>
                <h1>La fuerza está<br>en cada <em>pieza</em></h1>
                <p class="hero-description">Cada kilómetro cuenta. Encuentra los repuestos que mantienen tu camión y tu negocio en movimiento.</p>
                <a class="cta" href="#catalogo">Explorar catálogo</a>
            </div>
            <button class="motion-control" id="motion-control" type="button" aria-pressed="false">Pausar animación</button>
        </div>
    </section>
    <section id="catalogo" class="catalogue" aria-labelledby="catalogue-title">
        <div class="catalogue-heading"><div><p class="eyebrow dark"><span></span> PIEZAS QUE RESPONDEN</p><h2 id="catalogue-title">Catálogo de productos</h2></div><div class="catalogue-intro"><p>Explora nuestro catálogo y encuentra<br>lo que tu camión necesita para seguir.</p></div></div>
        <form class="catalogue-filters" id="catalogue-filters" role="search" aria-label="Filtrar catálogo">
            <label class="search-field"><svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></svg><span class="sr-only">Buscar producto</span><input type="search" id="product-search" placeholder="Buscar por pieza o referencia" autocomplete="off"></label>
            <label class="select-field"><span>Sistema</span><select id="system-filter"><option value="all">Todos los sistemas</option><option value="frenos">Frenos</option><option value="suspension">Suspensión</option><option value="motor">Motor y filtración</option><option value="transmision">Transmisión</option></select></label>
            <label class="select-field"><span>Marca</span><select id="brand-filter"><option value="all">Todas las marcas</option></select></label>
            <label class="select-field"><span>OEM</span><input type="text" id="oem-filter" placeholder="Escribe una referencia OEM" autocomplete="off" maxlength="80"></label>
        </form>
        <h3 id="catalogue-list-title" class="catalogue-list-title">Novedades para tu flota</h3>
        <div class="catalogue-meta"><p id="results-count" role="status" aria-live="polite">3 productos</p></div>
        <div id="product-grid" class="product-grid">
            @foreach ($catalog['newProducts'] as $product)
                <x-producto-card :producto="$product" />
            @endforeach
        </div>
        @foreach (array_merge($catalog['products'], $catalog['newProducts']) as $product)
            <template data-product-template="{{ $product['id'] }}"><x-producto-card :producto="$product" /></template>
        @endforeach
        <div id="empty-state" class="empty-state" hidden><span>NO HAY COINCIDENCIAS</span><h3>Busquemos otra pieza</h3><p>Prueba con otro nombre o cambia los filtros.</p><button id="reset-filters" type="button" class="text-button">Limpiar filtros <span>↗</span></button></div>
        <nav class="catalogue-pagination" id="catalogue-pagination" aria-label="Páginas del catálogo"></nav>
    </section>

    <section class="team-banner" aria-label="Equipo de Imperial Parts Import SAC">
        <img src="/images/team-banner.png" alt="Equipo de Imperial junto a un camión de reparto con la identidad de la empresa" width="1600" height="893" loading="lazy" decoding="async">
    </section>
    <section id="marcas" class="brands-section" aria-labelledby="brands-title">
        <div class="brands-heading" data-reveal><h2 id="brands-title" class="eyebrow"><span></span> MARCAS LÍDERES</h2></div>
        <div class="brand-roster" aria-label="Marcas de referencia del catálogo">
            <img src="/images/brands/gates.png" alt="Gates" width="180" height="80" loading="lazy">
            <img src="/images/brands/dt.svg" alt="DT Spare Parts" width="150" height="100" loading="lazy">
            <img src="/images/brands/sachs.svg" alt="SACHS" width="180" height="80" loading="lazy">
            <img src="/images/brands/cobreq.png" alt="Cobreq" width="180" height="80" loading="lazy">
            <span class="engine-wordmark" aria-label="Engine Parts">ENGINE<br>PARTS</span>
            <img src="/images/brands/haldex.svg" alt="Haldex" width="180" height="80" loading="lazy">
        </div>
    </section>
<section id="sistemas" class="systems-section" aria-labelledby="systems-title"><div class="systems-heading" data-reveal><div><p class="eyebrow dark"><span></span> ENCUENTRA LA PIEZA CORRECTA</p><h2 id="systems-title">Repuestos por sistema</h2></div><p>Soluciones para cada parte de tu flota.</p></div><div class="system-panels" data-reveal><article class="system-panel"><img src="/images/catalog/brake.jpg" alt="Repuesto de frenos" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">01</span><h3 class="system-label">Frenos</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-1" aria-label="Ver marcas y repuestos de Frenos"></button><div class="system-detail" id="system-detail-1" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Frenos</h4><dl><div><dt>WABCO</dt><dd>Compresoras, secadores de aire, válvulas de pedal de freno, válvulas relé y válvulas de 4 vías</dd></div><div><dt>Knorr Bremse</dt><dd>Compresoras y moduladores de aire</dd></div><div><dt>Yumak</dt><dd>Compresoras de aire</dd></div><div><dt>Quinelato</dt></div></dl></div></article><article class="system-panel"><img src="/images/catalog/shock.jpg" alt="Repuesto de suspensión y dirección" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">02</span><h3 class="system-label">Suspensión y dirección</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-2" aria-label="Ver marcas y repuestos de Suspensión y dirección"></button><div class="system-detail" id="system-detail-2" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Suspensión y dirección</h4><dl><div><dt>SABO</dt><dd>Bolsas de aire</dd></div><div><dt>SEM</dt><dd>Amortiguadores de cabina y de suspensión</dd></div><div><dt>R&G Automotives</dt></div></dl></div></article><article class="system-panel"><img src="/images/catalog/radiator.jpg" alt="Repuesto de refrigeración" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">03</span><h3 class="system-label">Refrigeración</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-3" aria-label="Ver marcas y repuestos de Refrigeración"></button><div class="system-detail" id="system-detail-3" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Refrigeración</h4><dl><div><dt>BEHR</dt><dd>Radiadores e intercooler</dd></div><div><dt>Modine</dt><dd>Enfriadores de caja y de motor</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/gear.jpg" alt="Repuesto de transmisión" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">04</span><h3 class="system-label">Transmisión</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-4" aria-label="Ver marcas y repuestos de Transmisión"></button><div class="system-detail" id="system-detail-4" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Transmisión</h4><dl><div><dt>Euroricambi</dt><dd>Engranajes, sincronizadores y piñones</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/clutch.jpg" alt="Repuesto de embrague" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">05</span><h3 class="system-label">Embrague</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-5" aria-label="Ver marcas y repuestos de Embrague"></button><div class="system-detail" id="system-detail-5" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Embrague</h4><dl><div><dt>Kongsberg</dt><dd>Servo de embrague y reparos de servo de embrague</dd></div><div><dt>Valeo</dt><dd>Servo de embrague y kit de embrague</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/filter.jpg" alt="Repuesto de filtración" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">06</span><h3 class="system-label">Filtración</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-6" aria-label="Ver marcas y repuestos de Filtración"></button><div class="system-detail" id="system-detail-6" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Filtración</h4><dl><div><dt>Donaldson</dt><dd>Filtros de aire y combustible, separadores de líquidos, filtros de caja y corona, y filtros de urea</dd></div></dl></div></article><article class="system-panel"><img src="/images/catalog/bearing.jpg" alt="Repuesto de cubos y ruedas" width="700" height="700" loading="lazy" decoding="async"><span class="system-number" aria-hidden="true">07</span><h3 class="system-label">Cubos y ruedas</h3><button class="system-toggle" type="button" aria-expanded="false" aria-controls="system-detail-7" aria-label="Ver marcas y repuestos de Cubos y ruedas"></button><div class="system-detail" id="system-detail-7" hidden><span class="system-detail-kicker">REPUESTOS POR SISTEMA</span><h4>Cubos y ruedas</h4><dl><div><dt>FAG</dt><dd>Rodamientos de rueda</dd></div><div><dt>KACO</dt><dd>Retenes de rueda</dd></div></dl></div></article></div></section>
    <section id="nosotros" class="about-section" aria-labelledby="about-title">
        <div class="about-photo" data-reveal>
            <img src="/images/about-volvo-fmx.png" alt="Volvo FMX azul y naranja en una exposición" width="1122" height="1402" loading="eager" decoding="async" fetchpriority="low">
            <div class="about-since"><span>DESDE</span><strong>2020</strong></div>

        </div>
        <div class="about-content">
            <span class="about-watermark" aria-hidden="true">IMPERIAL</span>
            <div data-reveal><p class="eyebrow"><span></span> NOSOTROS</p><h2 id="about-title">El respaldo que<br>mueve tu <em>flota</em></h2>
            <p class="about-intro">En Imperial Parts Import S.A.C. sabemos que tu negocio no puede detenerse. Importamos y distribuimos repuestos para camiones, buses y remolques, con atención especializada para flotas, talleres y distribuidores. Te ayudamos a identificar la pieza que necesitas para que cada unidad vuelva a la ruta.</p></div>
            <div class="about-principles">
                <article class="about-principle" data-reveal><span class="principle-number" aria-hidden="true">01</span><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="29" cy="35" r="23"/><circle cx="29" cy="35" r="14"/><path d="m29 35 25-25M45 9l-1 12 12-1M29 29a6 6 0 1 0 6 6"/></svg><div><h3>Visión</h3><p>Ser el referente nacional en abastecimiento de repuestos para camiones, buses y remolques, reconocidos por nuestra eficiencia logística, calidad certificada y respaldo técnico.</p></div></article>
                <article class="about-principle" data-reveal><span class="principle-number" aria-hidden="true">02</span><svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="25"/><path d="m45 19-8 18-18 8 8-18Z"/><circle cx="32" cy="32" r="2"/></svg><div><h3>Misión</h3><p>Importar y distribuir repuestos de alto rendimiento para transporte pesado y comercial, garantizando disponibilidad inmediata y asesoría técnica especializada para mantener la operatividad de cada flota.</p></div></article>
            </div>
        </div>
    </section>


</main>
@endsection
