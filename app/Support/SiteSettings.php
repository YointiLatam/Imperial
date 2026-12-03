<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Support\Facades\Cache;

/**
 * Lectura de la configuración del sitio (tabla settings) con caché.
 *
 * Desde cualquier vista Blade:
 *
 *   @inject('settings', \App\Support\SiteSettings::class)
 *   {{ $settings->get('correo') }}
 */
class SiteSettings
{
    private const CACHE_KEY = 'site_settings';

    /**
     * Devuelve null si la clave no existe o está vacía.
     */
    public function get(string $clave): ?string
    {
        $valor = $this->all()[$clave] ?? null;

        return blank($valor) ? null : $valor;
    }

    /**
     * @return array<string, string|null>
     */
    public function all(): array
    {
        return $this->cache()->rememberForever(
            self::CACHE_KEY,
            fn () => Setting::pluck('valor', 'clave')->all(),
        );
    }

    public function olvidar(): void
    {
        $this->cache()->forget(self::CACHE_KEY);
    }

    private function cache(): Repository
    {
        return Cache::store(config('imperial.settings_cache_store'));
    }
}
