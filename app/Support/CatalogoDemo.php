<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Productos de demostración (resources/data/catalog.json). Se elimina cuando el sitio
 * público lea de la tabla productos (tarjetas B8 y B9).
 */
class CatalogoDemo
{
    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function productos(): Collection
    {
        return self::grupo('products');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function novedades(): Collection
    {
        return self::grupo('newProducts');
    }

    /**
     * @param  array<string, mixed>  $producto
     */
    public static function slug(array $producto): string
    {
        return Str::slug("{$producto['name']} {$producto['id']}");
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private static function grupo(string $clave): Collection
    {
        $catalogo = json_decode(file_get_contents(resource_path('data/catalog.json')), true, 512, JSON_THROW_ON_ERROR);

        return collect($catalogo[$clave]);
    }
}
