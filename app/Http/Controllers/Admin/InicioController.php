<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Reclamacion;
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
                // El Libro de Reclamaciones solo lo atiende el administrador.
                'reclamos' => auth()->user()->isAdministrador() ? Reclamacion::whereNull('respondido_at')->count() : null,
            ],
            'recientes' => Producto::with('marca')->latest('updated_at')->latest('id')->limit(5)->get(),
        ]);
    }
}
