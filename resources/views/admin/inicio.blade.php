@extends('layouts.admin')

@section('titulo', 'Inicio')
@section('clase_pagina', 'admin-tablero')

@push('scripts')
<script>
const slides=[...document.querySelectorAll('.admin-slide')],dots=[...document.querySelectorAll('[data-slide]')],motion=matchMedia('(prefers-reduced-motion: reduce)'),slider=document.querySelector('.admin-slider');
let currentSlide=0,slideTimer,slideRequest=0;
// Solo se descargan la foto visible y la siguiente (el resto espera en data-src).
const loadSlide=i=>{const s=slides[i];if(s.dataset.src){s.src=s.dataset.src;delete s.dataset.src;}};
function restartProgress(){clearTimeout(slideTimer);slider.classList.toggle('slider-auto',!motion.matches);dots.forEach(dot=>dot.classList.remove('is-timing'));if(document.hidden||motion.matches)return;void slider.offsetWidth;dots[currentSlide].classList.add('is-timing');loadSlide((currentSlide+1)%slides.length);slideTimer=setTimeout(()=>showSlide((currentSlide+1)%slides.length),6000);}
async function showSlide(index){clearTimeout(slideTimer);const request=++slideRequest;loadSlide(index);try{await slides[index].decode();}catch{restartProgress();return;}if(request!==slideRequest)return;slides[currentSlide].classList.remove('is-active');currentSlide=index;slides[index].classList.add('is-active');dots.forEach((dot,i)=>dot.setAttribute('aria-pressed',String(i===index)));restartProgress();}
dots.forEach((dot,i)=>dot.addEventListener('click',()=>showSlide(i)));document.addEventListener('visibilitychange',restartProgress);motion.addEventListener('change',restartProgress);restartProgress();
</script>
@endpush

@section('contenido')
<main class="admin-main">
<section class="admin-welcome admin-slider admin-welcome-compacto" aria-labelledby="admin-title">
<img class="admin-slide is-active" src="/images/admin-welcome-official.webp" width="1400" height="788" alt="Equipo junto a un camión europeo Volvo en un centro logístico" fetchpriority="high">
<img class="admin-slide" data-src="/images/admin-slide-scania-official.webp" alt="Equipo Imperial junto a un camión Scania" width="1400" height="788" decoding="async">
<img class="admin-slide" data-src="/images/admin-slide-mercedes-official.webp" alt="Equipo Imperial junto a un Mercedes-Benz Actros" width="1400" height="788" decoding="async">
<img class="admin-slide" data-src="/images/admin-slide-volvo-official.webp" alt="Equipo Imperial junto a un Volvo FMX" width="1400" height="788" decoding="async">
<div class="admin-slider-controls">
<div class="admin-slide-dots" aria-label="Seleccionar imagen">
<button type="button" aria-label="Mostrar imagen 1" aria-pressed="true" data-slide="0">
</button>
<button type="button" aria-label="Mostrar imagen 2" aria-pressed="false" data-slide="1">
</button>
<button type="button" aria-label="Mostrar imagen 3" aria-pressed="false" data-slide="2">
</button>
<button type="button" aria-label="Mostrar imagen 4" aria-pressed="false" data-slide="3">
</button>
</div>
</div>
<div class="admin-welcome-copy">
<p class="eyebrow">
<span>
</span> IMPERIAL · ADMINISTRACIÓN</p>
<h1 id="admin-title">Bienvenido a Imperial</h1>
<p>El respaldo que mueve tu flota</p>
</div>
</section>

@php
    $tarjetas = [
        ['Productos publicados', $resumen['productos'], route('admin.productos'), null],
        ['Sin stock', $resumen['sinStock'], route('admin.productos', ['stock' => 'sin']), 'Se muestran como “Fuera de stock”.'],
        ['Sin foto', $resumen['sinFoto'], route('admin.productos', ['foto' => 'sin']), 'Se ven con una imagen genérica.'],
        ['En la papelera', $resumen['eliminados'], route('admin.productos', ['ver' => 'eliminados']), 'Se pueden restaurar.'],
        ['Marcas', $resumen['marcas'], route('admin.marcas'), null],
    ];
    if ($resumen['reclamos'] !== null) {
        array_unshift($tarjetas, ['Reclamos sin responder', $resumen['reclamos'], route('admin.reclamaciones'), 'Plazo: 15 días hábiles.']);
    }
@endphp

<section class="admin-resumen" aria-labelledby="resumen-titulo">
    <div class="admin-resumen-principal">
    <div class="admin-resumen-cabecera">
        <h2 id="resumen-titulo">Resumen del catálogo</h2>
        <div class="admin-atajos">
            <a class="profile-save" href="{{ route('admin.productos', ['nuevo' => 1]) }}">Nuevo producto</a>
            <a class="profile-secondary" href="{{ route('admin.marcas', ['nuevo' => 1]) }}">Nueva marca</a>
            <a class="profile-secondary" href="{{ route('inicio') }}" target="_blank" rel="noopener">Ver el sitio</a>
        </div>
    </div>

    <ul class="admin-cifras">
        @foreach ($tarjetas as [$titulo, $valor, $enlace, $nota])
            <li>
                <a href="{{ $enlace }}" @class(['admin-cifra', 'requiere-atencion' => $nota && $valor > 0 && $titulo !== 'En la papelera'])>
                    <span class="admin-cifra-valor">{{ number_format($valor) }}</span>
                    <span class="admin-cifra-titulo">{{ $titulo }}</span>
                    @if ($nota && $valor > 0)
                        <span class="admin-cifra-nota">{{ $nota }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
    </div>

    <div class="admin-recientes">
        <h3>Últimos productos actualizados</h3>
        @if ($recientes->isEmpty())
            <p>Aún no hay productos. <a href="{{ route('admin.productos', ['nuevo' => 1]) }}">Registra el primero</a>.</p>
        @else
            <ul>
                @foreach ($recientes as $producto)
                    <li>
                        <img src="{{ $producto->imagen_url ?? '/images/catalog/placeholder.svg' }}" alt="" width="48" height="48" loading="lazy">
                        <span>
                            <strong>{{ $producto->nombre }}</strong>
                            <small>{{ $producto->codigo }} · {{ $producto->marca->nombre }}</small>
                        </span>
                        <time datetime="{{ $producto->updated_at->toIso8601String() }}">{{ $producto->updated_at->locale('es')->diffForHumans() }}</time>
                        <a href="{{ route('catalogo.producto', $producto->slug) }}" target="_blank" rel="noopener" aria-label="Ver {{ $producto->nombre }} en el sitio">Ver</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
</main>
@endsection
