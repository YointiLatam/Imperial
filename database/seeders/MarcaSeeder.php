<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Marcas del diseño, con el logo que viene en public/images/brands.
 * Se puede ejecutar varias veces: no cambia el logo de una marca que ya tiene uno.
 */
class MarcaSeeder extends Seeder
{
    private const LOGOS = [
        'WABCO' => 'wabco.svg',
        'Valeo' => 'valeo.svg',
        'Dayco' => 'dayco.png',
        'TTT-auto' => 'ttt-auto.svg',
        'optibelt' => 'optibelt.svg',
        'Gates' => 'gates.png',
    ];

    public function run(): void
    {
        foreach (self::LOGOS as $nombre => $archivo) {
            $marca = Marca::where('slug', Str::slug($nombre))->first() ?? new Marca(['nombre' => $nombre]);

            if (blank($marca->logo_path)) {
                $marca->logo_path = "marcas/{$archivo}";
                Storage::disk('public')->put($marca->logo_path, file_get_contents(public_path("images/brands/{$archivo}")));
            }

            $marca->save();
        }
    }
}
