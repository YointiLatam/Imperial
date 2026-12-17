<?php

namespace App\Models;

use App\Support\SiteSettings;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['clave', 'valor'])]
class Setting extends Model
{
    /**
     * Claves de contacto y redes que usa el sitio.
     */
    public const CLAVES = [
        'razon_social', 'ruc',
        'whatsapp', 'whatsapp_2', 'telefono', 'correo', 'direccion',
        'facebook', 'tiktok', 'instagram',
    ];

    protected static function booted(): void
    {
        // Las actualizaciones masivas (Setting::query()->update) no disparan estos eventos.
        static::saved(fn () => app(SiteSettings::class)->olvidar());
        static::deleted(fn () => app(SiteSettings::class)->olvidar());
    }
}
