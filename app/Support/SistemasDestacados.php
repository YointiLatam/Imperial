<?php

namespace App\Support;

use App\Models\Producto;
use App\Models\Sistema;
use Illuminate\Support\Collection;

/**
 * Paneles de "Repuestos por sistema" del inicio.
 *
 * El texto (marcas y lo que suministra cada una) viene de
 * config('imperial.sistemas_destacados'); de la BD salen los enlaces al
 * catálogo filtrado y, si el panel no tiene imagen propia, una foto real.
 */
class SistemasDestacados
{
    /**
     * @return Collection<int, array{
     *     titulo: string,
     *     imagen: string|null,
     *     enfoque: string,
     *     marcas: array<string, string|null>,
     *     enlaces: list<array{nombre: string, url: string, total: int}>,
     * }>
     */
    public function paraInicio(): Collection
    {
        $paneles = collect(config('imperial.sistemas_destacados', []));

        $sistemas = Sistema::query()
            ->whereIn('nombre', $paneles->pluck('sistemas')->flatten()->unique())
            ->withCount('productos')
            ->get()
            ->keyBy('nombre');

        return $paneles->map(function (array $panel) use ($sistemas) {
            $delPanel = collect($panel['sistemas'])
                ->map(fn (string $nombre) => $sistemas->get($nombre))
                ->filter();

            return [
                'titulo' => $panel['titulo'],
                // Sin foto el panel usa un fondo de la marca (ver .system-panel.sin-foto).
                'imagen' => $panel['imagen'] ?? $this->fotoDeProducto($delPanel->pluck('id')->all()),
                // Punto de la foto que queda a la vista cuando la tarjeta está cerrada.
                'enfoque' => $panel['enfoque'] ?? 'center',
                'marcas' => $panel['marcas'] ?? [],
                // Un enlace por sistema con productos; nunca se llega a un catálogo vacío.
                'enlaces' => $delPanel
                    ->filter(fn (Sistema $sistema) => $sistema->productos_count > 0)
                    ->map(fn (Sistema $sistema) => [
                        'nombre' => $sistema->nombre,
                        'url' => url('/').'?sistema='.$sistema->id.'#catalogo',
                        'total' => $sistema->productos_count,
                    ])
                    ->values()
                    ->all(),
            ];
        });
    }

    /**
     * @param  list<int>  $sistemaIds
     */
    private function fotoDeProducto(array $sistemaIds): ?string
    {
        if ($sistemaIds === []) {
            return null;
        }

        return Producto::query()
            ->whereIn('sistema_id', $sistemaIds)
            ->whereNotNull('imagen_path')
            ->latest('id')
            ->first()
            ?->imagen_url;
    }
}
