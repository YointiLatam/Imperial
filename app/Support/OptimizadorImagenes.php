<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Reduce las imágenes subidas y las guarda como WebP en el disco "public".
 *
 * Una foto de 5 MB del celular queda en unos cientos de KB. Si el servidor no
 * puede procesarla (GD sin WebP, archivo raro), se guarda el original tal cual.
 */
class OptimizadorImagenes
{
    /**
     * Guarda la imagen subida en la carpeta y devuelve su ruta en el disco "public".
     */
    public function guardar(UploadedFile $archivo, string $carpeta, int $ladoMaximo): string
    {
        $webp = $this->aWebp($archivo->get(), $ladoMaximo, $this->orientacion($archivo->getRealPath()));

        if ($webp === null) {
            return $archivo->store($carpeta, 'public');
        }

        $ruta = trim($carpeta, '/').'/'.Str::random(40).'.webp';
        Storage::disk('public')->put($ruta, $webp);

        return $ruta;
    }

    /**
     * Optimiza una imagen que ya está en el disco "public". Devuelve la ruta nueva,
     * o null si no se pudo o ya era WebP. El archivo anterior no se borra.
     */
    public function optimizarExistente(string $ruta, int $ladoMaximo): ?string
    {
        $disco = Storage::disk('public');

        if (str_ends_with(strtolower($ruta), '.webp') || ! $disco->exists($ruta)) {
            return null;
        }

        $webp = $this->aWebp($disco->get($ruta), $ladoMaximo, $this->orientacion($disco->path($ruta)));

        if ($webp === null) {
            return null;
        }

        $nueva = preg_replace('/\.[^.\/]+$/', '', $ruta).'.webp';
        $disco->put($nueva, $webp);

        return $nueva;
    }

    public static function disponible(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromstring');
    }

    private function aWebp(string $contenido, int $ladoMaximo, int $orientacion): ?string
    {
        if (! static::disponible()) {
            return null;
        }

        $imagen = @imagecreatefromstring($contenido);

        if (! $imagen instanceof GdImage) {
            return null;
        }

        $imagen = $this->enderezar($imagen, $orientacion);
        $imagen = $this->reducir($imagen, $ladoMaximo);

        ob_start();
        $ok = imagewebp($imagen, null, (int) config('imperial.imagenes.calidad', 80));
        $webp = ob_get_clean();

        return $ok && $webp !== '' ? $webp : null;
    }

    private function reducir(GdImage $imagen, int $ladoMaximo): GdImage
    {
        $ancho = imagesx($imagen);
        $alto = imagesy($imagen);

        if (! imageistruecolor($imagen)) {
            imagepalettetotruecolor($imagen);
        }

        imagealphablending($imagen, false);
        imagesavealpha($imagen, true);

        if (max($ancho, $alto) <= $ladoMaximo) {
            return $imagen;
        }

        $escala = $ladoMaximo / max($ancho, $alto);
        $nuevoAncho = max(1, (int) round($ancho * $escala));
        $nuevoAlto = max(1, (int) round($alto * $escala));

        $reducida = imagecreatetruecolor($nuevoAncho, $nuevoAlto);
        // Conserva la transparencia de los logos PNG/WebP.
        imagealphablending($reducida, false);
        imagesavealpha($reducida, true);
        imagefill($reducida, 0, 0, imagecolorallocatealpha($reducida, 0, 0, 0, 127));
        imagecopyresampled($reducida, $imagen, 0, 0, 0, 0, $nuevoAncho, $nuevoAlto, $ancho, $alto);

        return $reducida;
    }

    // Las fotos del celular vienen giradas y lo indican en el EXIF; WebP no lo guarda.
    private function enderezar(GdImage $imagen, int $orientacion): GdImage
    {
        $girada = match ($orientacion) {
            3 => imagerotate($imagen, 180, 0),
            6 => imagerotate($imagen, -90, 0),
            8 => imagerotate($imagen, 90, 0),
            default => null,
        };

        return $girada instanceof GdImage ? $girada : $imagen;
    }

    private function orientacion(string|false $ruta): int
    {
        if (! $ruta || ! function_exists('exif_read_data')) {
            return 1;
        }

        $exif = @exif_read_data($ruta);

        return is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
    }
}
