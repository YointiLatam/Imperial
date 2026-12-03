<?php

namespace App\Livewire\Concerns;

use App\Models\Marca;
use Closure;
use Illuminate\Support\Str;

/**
 * Reglas de una marca, compartidas entre su pantalla y el registro rápido desde productos.
 */
trait ValidaMarcas
{
    // La dirección (slug) también es única: "Mann Filter" y "mann-filter" son la misma marca.
    protected function nombreDeMarcaLibre(Marca $marca): Closure
    {
        return function (string $campo, mixed $valor, Closure $fallar) use ($marca) {
            $slug = Str::slug($valor);

            if ($slug === '') {
                $fallar('El nombre debe tener letras o números.');
            } elseif (Marca::where('slug', $slug)->whereKeyNot($marca->id ?? 0)->exists()) {
                $fallar('Ya existe una marca con este nombre.');
            }
        };
    }

    /**
     * @return array<int, string>
     */
    protected function reglasLogo(bool $obligatorio): array
    {
        return [$obligatorio ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
    }

    /**
     * @return array<string, string>
     */
    protected function mensajesDeMarca(string $nombre, string $logo): array
    {
        return [
            "{$nombre}.required" => 'Escribe el nombre de la marca.',
            "{$nombre}.max" => 'Máximo 100 caracteres.',
            "{$logo}.required" => 'Sube el logo de la marca.',
            "{$logo}.image" => 'El logo debe ser una imagen JPG, PNG o WEBP.',
            "{$logo}.mimes" => 'El logo debe ser una imagen JPG, PNG o WEBP.',
            "{$logo}.max" => 'El logo no puede pesar más de 5 MB.',
            "{$logo}.uploaded" => 'No se pudo subir el archivo. Recuerda que el máximo es 5 MB.',
        ];
    }
}
