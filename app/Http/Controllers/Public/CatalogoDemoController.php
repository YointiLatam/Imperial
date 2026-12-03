<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\CatalogoDemo;
use Illuminate\View\View;

class CatalogoDemoController extends Controller
{
    public function inicio(): View
    {
        return view('public.inicio', [
            'productos' => CatalogoDemo::productos(),
            'novedades' => CatalogoDemo::novedades(),
        ]);
    }

    public function producto(string $slug): View
    {
        $todos = CatalogoDemo::productos()->concat(CatalogoDemo::novedades());
        $producto = $todos->first(fn (array $item) => CatalogoDemo::slug($item) === $slug);

        abort_if($producto === null, 404);

        // Primero los del mismo sistema.
        $similares = $todos->where('id', '!=', $producto['id'])
            ->sortByDesc(fn (array $item) => $item['category'] === $producto['category'])
            ->values();

        return view('public.producto', [
            'producto' => $producto,
            'similares' => $similares,
            'whatsappMensaje' => "Hola, me interesa el producto {$producto['name']} (código {$producto['id']})",
        ]);
    }
}
