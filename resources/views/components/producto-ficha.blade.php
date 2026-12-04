{{-- Ficha del detalle público; el panel la reutiliza como vista previa. --}}
@props(['producto'])

<div class="public-product-layout">
    <div class="public-product-photo">
        <span class="detail-stock {{ $producto['stock'] ? '' : 'out' }}">{{ $producto['stock'] ? 'En stock' : 'Fuera de stock' }}</span>
        <img src="{{ $producto['image'] ?? '/images/catalog/placeholder.svg' }}" alt="{{ $producto['name'] }}" width="600" height="520">
    </div>
    <article class="public-product-info">
        <div class="detail-brand">
            <span>MARCA</span>
            @if ($producto['brandLogo'])
                <img src="{{ $producto['brandLogo'] }}" alt="{{ $producto['brand'] }}">
            @else
                <strong>{{ $producto['brand'] }}</strong>
            @endif
        </div>
        <dl class="detail-codes">
            <div><dt>Código</dt><dd>{{ $producto['id'] }}</dd></div>
            <div><dt>OEM</dt><dd>{{ $producto['oem'] ?? 'Por confirmar' }}</dd></div>
        </dl>
        @if ($producto['description'])
            <h2>Descripción</h2>
            <p>{{ $producto['description'] }}</p>
        @endif
        @if ($producto['application'])
            <h2>Aplicación</h2>
            <p>{{ $producto['application'] }}</p>
        @endif
        {{ $slot }}
    </article>
</div>
