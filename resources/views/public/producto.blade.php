@extends('layouts.public', ['publicVariant' => 'detail'])
@section('title', 'Producto — Imperial')
@section('body-class', 'product-detail-page')
@section('head')
@vite(['resources/css/app.css', 'resources/js/product-detail.js'])
@endsection
@section('content')
<main class="public-product-main"><p class="profile-breadcrumb"><a href="/">Inicio</a> / <a href="/#catalogo">Catálogo</a> / <span id="product-breadcrumb">Producto</span></p><div id="public-product" data-whatsapp-number="{{ preg_replace('/\D/', '', (string) config('site.whatsapp_number')) }}"></div><section class="similar-section" aria-labelledby="similar-title"><h2 id="similar-title">Productos similares</h2><div class="product-grid" id="similar-products"></div><nav id="similar-pagination" class="catalogue-pagination" aria-label="Productos similares"></nav></section>@foreach ($catalogProducts as $product)
<template data-similar-template="{{ $product['id'] }}"><x-producto-card :producto="$product" /></template>
@endforeach
</main>
@endsection
