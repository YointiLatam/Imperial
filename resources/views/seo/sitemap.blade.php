{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
    <url>
        <loc>{{ url('/') }}</loc>
        @if ($actualizado)
            <lastmod>{{ $actualizado->toAtomString() }}</lastmod>
        @endif
    </url>
    <url>
        <loc>{{ route('reclamaciones.create') }}</loc>
    </url>
    @foreach ($productos as $producto)
        <url>
            <loc>{{ route('catalogo.producto', $producto->slug) }}</loc>
            <lastmod>{{ $producto->updated_at->toAtomString() }}</lastmod>
            @if ($producto->imagen_url)
                <image:image>
                    <image:loc>{{ url($producto->imagen_url) }}</image:loc>
                </image:image>
            @endif
        </url>
    @endforeach
</urlset>
