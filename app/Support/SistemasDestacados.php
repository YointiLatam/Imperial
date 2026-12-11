<?php

namespace App\Support;

use App\Models\Producto;
use App\Models\Sistema;
use Illuminate\Support\Collection;

/**
 * Paneles de "Repuestos por sistema" del inicio.
 *
 * El texto (marcas y lo que suministra cada una) viene de
 * config('imperial.sistemas_destacados'); si el panel no tiene imagen propia,
 * se usa la foto de un producto de esos sistemas.
 */
class SistemasDestacados
{
    /**
     * @return Collection<int, array{
     *     titulo: string,
     *     imagen: string|null,
     *     enfoque: string,
     *     marcas: array<string, string|null>,
     * }>
     */
    public function paraInicio(): Collection
    {
        $paneles = collect(config('imperial.sistemas_destacados', []));

        $sistemas = Sistema::query()
            ->whereIn('nombre', $paneles->pluck('sistemas')->flatten()->unique())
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
