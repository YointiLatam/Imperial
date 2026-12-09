<?php

namespace App\Console\Commands;

use App\Models\Marca;
use App\Models\Producto;
use App\Support\OptimizadorImagenes;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Pasa a WebP reducido las imágenes subidas antes de que existiera la optimización.
 * Se puede ejecutar varias veces: las que ya son WebP (o SVG) se saltan.
 */
class OptimizarImagenes extends Command
{
    protected $signature = 'imperial:optimizar-imagenes {--simular : Solo muestra lo que haría, sin cambiar nada}';

    protected $description = 'Reduce y convierte a WebP las imágenes de productos y los logos de marcas ya subidos';

    public function handle(OptimizadorImagenes $optimizador): int
    {
        if (! OptimizadorImagenes::disponible()) {
            $this->error('PHP no tiene GD con soporte WebP: no se puede optimizar.');

            return self::FAILURE;
        }

        $simular = (bool) $this->option('simular');
        $totales = ['optimizadas' => 0, 'saltadas' => 0, 'ahorro' => 0];

        // Los productos de la papelera también: se pueden restaurar.
        $grupos = [
            'productos' => [Producto::withTrashed()->whereNotNull('imagen_path'), 'imagen_path', config('imperial.imagenes.producto')],
            'marcas' => [Marca::whereNotNull('logo_path'), 'logo_path', config('imperial.imagenes.logo')],
        ];

        foreach ($grupos as $nombre => [$consulta, $columna, $lado]) {
            $this->components->info(ucfirst($nombre));

            $consulta->orderBy('id')->each(function (Model $registro) use ($optimizador, $columna, $lado, $simular, &$totales) {
                $ruta = $registro->{$columna};
                $antes = $this->tamano($ruta);

                if ($simular) {
                    $this->components->twoColumnDetail($ruta, $this->esOptimizable($ruta) ? 'se optimizaría' : 'se salta');

                    return;
                }

                $nueva = $optimizador->optimizarExistente($ruta, $lado);

                if ($nueva === null) {
                    $totales['saltadas']++;
                    $this->components->twoColumnDetail($ruta, '<fg=gray>se salta</>');

                    return;
                }

                // Guardar sin tocar updated_at / updated_by: no es una edición del usuario.
                $registro->timestamps = false;
                $registro->{$columna} = $nueva;
                $registro->saveQuietly();

                if ($nueva !== $ruta) {
                    Storage::disk('public')->delete($ruta);
                }

                $despues = $this->tamano($nueva);
                $totales['optimizadas']++;
                $totales['ahorro'] += max(0, $antes - $despues);
                $this->components->twoColumnDetail($ruta, sprintf('<fg=green>%s → %s</>', $this->legible($antes), $this->legible($despues)));
            });
        }

        if (! $simular) {
            $this->newLine();
            $this->components->info(sprintf(
                '%d optimizadas, %d saltadas. Ahorro: %s.',
                $totales['optimizadas'], $totales['saltadas'], $this->legible($totales['ahorro']),
            ));
        }

        return self::SUCCESS;
    }

    private function esOptimizable(string $ruta): bool
    {
        return Storage::disk('public')->exists($ruta)
            && preg_match('/\.(jpe?g|png|gif|bmp)$/i', $ruta) === 1;
    }

    private function tamano(string $ruta): int
    {
        return Storage::disk('public')->exists($ruta) ? Storage::disk('public')->size($ruta) : 0;
    }

    private function legible(int $bytes): string
    {
        return $bytes >= 1048576 ? round($bytes / 1048576, 1).' MB' : round($bytes / 1024).' KB';
    }
}
