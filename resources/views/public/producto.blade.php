@extends('layouts.public', ['publicVariant' => 'detail'])

@section('title', $producto['name'].' — Imperial Parts Import SAC')
@section('body-class', 'product-detail-page')

@section('head')
    @vite(['resources/css/app.css', 'resources/js/product-detail.js'])
@endsection

@section('content')
<main class="public-product-main">
    <p class="profile-breadcrumb"><a href="/">Inicio</a> / <a href="/#catalogo">Catálogo</a> / <span>{{ $producto['name'] }}</span></p>

    <h1>{{ $producto['name'] }}</h1>
    <div class="public-product-layout">
        <div class="public-product-photo">
            <span class="detail-stock {{ $producto['stock'] ? '' : 'out' }}">{{ $producto['stock'] ? 'En stock' : 'Fuera de stock' }}</span>
            <img src="/images/catalog/placeholder.svg" alt="{{ $producto['name'] }}" width="600" height="520">
        </div>
        <article class="public-product-info">
            <div class="detail-brand"><span>MARCA</span><strong>{{ $producto['brand'] }}</strong></div>
            <dl class="detail-codes">
                <div><dt>Código</dt><dd>{{ $producto['id'] }}</dd></div>
                <div><dt>OEM</dt><dd>{{ $producto['oem'] ?? 'Por confirmar' }}</dd></div>
            </dl>
            <h2>Descripción</h2>
            <p>{{ $producto['description'] }}</p>
            <h2>Aplicación</h2>
            <p>{{ $producto['application'] }}</p>
        </article>
    </div>

    <section class="similar-section" aria-labelledby="similar-title">
        <h2 id="similar-title">Productos similares</h2>
        <div class="product-grid" id="similar-products">
            @foreach ($similares as $similar)
                <x-producto-card :producto="$similar" />
            @endforeach
        </div>
        <nav id="similar-pagination" class="catalogue-pagination" aria-label="Productos similares"></nav>
    </section>
</main>
@endsection
