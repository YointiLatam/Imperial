<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarruselImagen;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\View\View;

/**
 * Inicio del panel: bienvenida, resumen del catálogo y accesos directos.
 */
class InicioController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.inicio', [
            'resumen' => [
                'productos' => Producto::count(),
                'sinStock' => Producto::where('stock', 0)->count(),
                'sinFoto' => Producto::whereNull('imagen_path')->count(),
                'eliminados' => Producto::onlyTrashed()->count(),
                'marcas' => Marca::count(),
                // El carrusel del inicio solo lo administra el administrador.
                'carrusel' => auth()->user()->isAdministrador() ? CarruselImagen::count() : null,
            ],
            'recientes' => Producto::with('marca')->latest('updated_at')->latest('id')->limit(5)->get(),
        ]);
    }
}
