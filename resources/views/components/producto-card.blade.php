@props(['producto'])

<a class="product-card" data-producto="{{ $producto['id'] }}"
   href="{{ route('catalogo.producto', $producto['slug'] ?? \App\Support\CatalogoDemo::slug($producto)) }}" aria-label="Ver {{ $producto['name'] }}">
    <div class="product-visual">
        <span class="product-stock {{ $producto['stock'] ? '' : 'out' }}">{{ $producto['stock'] ? 'EN STOCK' : 'FUERA DE STOCK' }}</span>
        <img src="{{ $producto['image'] ?? '/images/catalog/placeholder.svg' }}" alt="{{ $producto['name'] }}" width="600" height="520" loading="lazy" decoding="async">
    </div>
    <div class="product-info">
        <h3>{{ $producto['name'] }}</h3>
        <p class="product-brand">{{ $producto['brand'] }}</p>
        <p class="product-description">{{ implode(' · ', array_filter([$producto['application'], $producto['system']])) }}</p>
    </div>
</a>
