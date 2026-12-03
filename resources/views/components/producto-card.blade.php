@props(['producto'])
<a class="product-card" href="{{ route('product.detail.preview', ['producto' => $producto['id']]) }}" aria-label="Ver {{ $producto['name'] }}">
    <div class="product-visual">
        <span class="product-stock {{ $producto['stock'] ? '' : 'out' }}"><span>{{ $producto['stock'] ? 'EN STOCK' : 'FUERA DE STOCK' }}</span></span>
        <img src="/images/catalog/{{ $producto['model'] }}.jpg" alt="{{ $producto['name'] }}, fotografía de referencia" width="600" height="520" loading="lazy" decoding="async">
        <span class="product-code">{{ $producto['id'] }}</span>
    </div>
    <div class="product-info">
        <p class="product-category">{{ $producto['label'] }}</p>
        <h3>{{ $producto['name'] }}</h3>
        <p class="product-brand">{{ $producto['brand'] }}</p>
        <p class="product-description">{{ $producto['application'] }} · {{ $producto['system'] }}</p>
        <div class="product-card-bottom"><span class="product-detail" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 19 19 5M5 5h14v14"/></svg></span></div>
    </div>
</a>
