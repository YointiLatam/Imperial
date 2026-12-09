<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Valores de ejemplo del diseño. WhatsApp y redes quedan vacíos hasta tener los oficiales.
     */
    private const VALORES = [
        'razon_social' => 'Imperial Parts Import S.A.C.',
        'telefono' => '+51 987 654 321',
        'correo' => 'contacto@imperialpartsimport.com',
        'direccion' => 'Lima, Perú',
    ];

    public function run(): void
    {
        // firstOrCreate: volver a ejecutar el seeder no pisa lo editado desde el panel.
        foreach (Setting::CLAVES as $clave) {
            Setting::firstOrCreate(['clave' => $clave], ['valor' => self::VALORES[$clave] ?? null]);
        }
    }
}
