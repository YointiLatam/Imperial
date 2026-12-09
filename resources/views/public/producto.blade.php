@extends('layouts.public', ['publicVariant' => 'detail'])

@section('title', $producto['name'].' — Imperial Parts Import SAC')
@section('description', $descripcion)
@section('body-class', 'product-detail-page')
@section('og-type', 'product')
@if ($producto['image'])
    @section('og-image', url($producto['image']))
@endif

@push('structured-data')
    @foreach ($datosEstructurados as $bloque)
        <x-json-ld :datos="$bloque" />
    @endforeach
@endpush

@section('head')
    @vite(['resources/css/app.css', 'resources/js/product-detail.js'])
@endsection

@section('content')
<main class="public-product-main">
    <p class="profile-breadcrumb"><a href="/">Inicio</a> / <a href="/#catalogo">Catálogo</a> / <span>{{ $producto['name'] }}</span></p>

    <h1>{{ $producto['name'] }}</h1>
    <x-producto-ficha :producto="$producto">
        <x-public.whatsapp-ficha :mensaje="$whatsappMensaje" />
    </x-producto-ficha>

    @if ($similares->isNotEmpty())
        <section class="similar-section" aria-labelledby="similar-title">
            <h2 id="similar-title">Productos similares</h2>
            <div class="product-grid" id="similar-products">
                @foreach ($similares as $similar)
                    <x-producto-card :producto="$similar" />
                @endforeach
            </div>
            <nav id="similar-pagination" class="catalogue-pagination" aria-label="Productos similares"></nav>
        </section>
    @endif
</main>
@endsection
