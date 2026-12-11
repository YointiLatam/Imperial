<?php

namespace App\Models;

use Database\Factories\CarruselImagenFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Una imagen del carrusel del inicio. Se muestran por "orden" (de menor a mayor).
 */
#[Fillable(['imagen_path', 'orden'])]
class CarruselImagen extends Model
{
    /** @use HasFactory<CarruselImagenFactory> */
    use HasFactory;

    protected $table = 'carrusel_imagenes';

    /**
     * @param  Builder<CarruselImagen>  $consulta
     */
    public function scopeEnOrden(Builder $consulta): void
    {
        $consulta->orderBy('orden')->orderBy('id');
    }

    /**
     * @return Attribute<string, never>
     */
    protected function url(): Attribute
    {
        return Attribute::get(fn () => Storage::disk('public')->url($this->imagen_path));
    }
}
