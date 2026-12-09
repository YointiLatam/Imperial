<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * Inicio y el detalle de cada producto activo, con su imagen.
     */
    public function sitemap(): Response
    {
        $productos = Producto::query()
            ->select(['id', 'nombre', 'slug', 'imagen_path', 'updated_at'])
            ->orderBy('id')
            ->get();

        return response()
            ->view('seo.sitemap', [
                'productos' => $productos,
                'actualizado' => $productos->max('updated_at'),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Fuera de producción se pide no indexar nada, para que un sitio de pruebas no
     * compita con el real en Google.
     */
    public function robots(): Response
    {
        $lineas = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /login', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lineas)."\n")->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
