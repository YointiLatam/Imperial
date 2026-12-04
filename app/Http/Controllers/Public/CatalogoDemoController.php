<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Support\CatalogoDemo;
use Illuminate\Support\Collection;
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

    // Los productos reales ya tienen detalle; los de demostración se mantienen hasta B8 y B9.
    public function producto(string $slug): View
    {
        if ($real = Producto::with(['marca', 'sistema'])->where('slug', $slug)->first()) {
            $similares = Producto::with(['marca', 'sistema'])
                ->where('sistema_id', $real->sistema_id)->whereKeyNot($real->id)
                ->latest('id')->limit(9)->get()
                ->map(fn (Producto $similar) => $similar->paraVista());

            return $this->detalle($real->paraVista(), $similares);
        }

        $todos = CatalogoDemo::productos()->concat(CatalogoDemo::novedades());
        $producto = $todos->first(fn (array $item) => CatalogoDemo::slug($item) === $slug);

        abort_if($producto === null, 404);

        // Primero los del mismo sistema.
        $similares = $todos->where('id', '!=', $producto['id'])
            ->sortByDesc(fn (array $item) => $item['category'] === $producto['category'])
            ->values();

        return $this->detalle($producto, $similares);
    }

    /**
     * @param  array<string, mixed>  $producto
     * @param  Collection<int, array<string, mixed>>  $similares
     */
    private function detalle(array $producto, Collection $similares): View
    {
        return view('public.producto', [
            'producto' => $producto,
            'similares' => $similares,
            'whatsappMensaje' => "Hola, me interesa el producto {$producto['name']} (código {$producto['id']})",
        ]);
    }
}
