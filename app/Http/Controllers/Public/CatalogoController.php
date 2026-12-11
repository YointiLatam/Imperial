<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CarruselImagen;
use App\Models\Marca;
use App\Models\Producto;
use App\Support\DatosEstructurados;
use App\Support\SistemasDestacados;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    public function inicio(DatosEstructurados $datos, SistemasDestacados $sistemas): View
    {
        return view('public.inicio', [
            'carrusel' => CarruselImagen::enOrden()->get(),
            'novedades' => Producto::with(['marca', 'sistema'])->latest('id')->limit(4)->get(),
            'marcas' => Marca::whereNotNull('logo_path')->orderBy('nombre')->get(),
            'sistemasDestacados' => $sistemas->paraInicio(),
            'datosEstructurados' => $datos->negocio(),
        ]);
    }

    public function producto(string $slug, DatosEstructurados $datos): View
    {
        $producto = Producto::with(['marca', 'sistema'])->where('slug', $slug)->firstOrFail();

        $similares = Producto::with(['marca', 'sistema'])
            ->where('sistema_id', $producto->sistema_id)->whereKeyNot($producto->id)
            ->latest('id')->limit(9)->get()
            ->map(fn (Producto $similar) => $similar->paraVista());

        return view('public.producto', [
            'producto' => $producto->paraVista(),
            'similares' => $similares,
            // Texto que muestran los buscadores y las vistas previas del enlace.
            'descripcion' => Str::limit(implode(' ', array_filter([
                "{$producto->nombre} {$producto->marca->nombre}, código {$producto->codigo}.",
                $producto->descripcion,
            ])), 155),
            'whatsappMensaje' => "Hola, me interesa el producto {$producto->nombre} (código {$producto->codigo})",
            'datosEstructurados' => $datos->producto($producto),
        ]);
    }
}
