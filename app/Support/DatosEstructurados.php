<?php

namespace App\Support;

use App\Models\Producto;

/**
 * Datos estructurados (schema.org, JSON-LD) para que Google entienda el negocio
 * y cada producto. Se imprimen con <x-json-ld>.
 */
class DatosEstructurados
{
    public function __construct(private SiteSettings $settings) {}

    /**
     * El negocio, en el inicio.
     *
     * @return array<string, mixed>
     */
    public function negocio(): array
    {
        $direccion = $this->settings->get('direccion');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'AutoPartsStore',
            '@id' => url('/').'#negocio',
            'name' => 'Imperial Parts Import SAC',
            'description' => 'Repuestos para transporte pesado.',
            'url' => url('/'),
            'logo' => asset('images/imperial-logo-vertical.png'),
            'image' => asset('images/og-imperial.jpg'),
            'telephone' => $this->settings->get('telefono') ?? $this->settings->get('whatsapp'),
            'email' => $this->settings->get('correo'),
            'address' => $direccion ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $direccion,
                'addressCountry' => 'PE',
            ] : null,
            'sameAs' => array_values(array_filter([
                $this->settings->get('facebook'),
                $this->settings->get('tiktok'),
                $this->settings->get('instagram'),
            ])) ?: null,
        ]);
    }

    /**
     * Un producto y su ruta de migas, en su detalle. El precio no es público.
     *
     * @return list<array<string, mixed>>
     */
    public function producto(Producto $producto): array
    {
        $url = route('catalogo.producto', $producto->slug);

        return [
            array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $producto->nombre,
                'sku' => $producto->codigo,
                'mpn' => $producto->oem,
                'brand' => ['@type' => 'Brand', 'name' => $producto->marca->nombre],
                'category' => $producto->sistema->nombre,
                'description' => $producto->descripcion,
                'image' => $producto->imagen_url ? url($producto->imagen_url) : null,
                'url' => $url,
            ]),
            [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $producto->nombre, 'item' => $url],
                ],
            ],
        ];
    }
}
