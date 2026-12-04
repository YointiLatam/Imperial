<?php

namespace App\Models;

use Database\Factories\ProductoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'nombre', 'marca_id', 'sistema_id', 'codigo', 'oem', 'precio',
    'stock', 'descripcion', 'aplicacion', 'imagen_path',
])]
class Producto extends Model
{
    /** @use HasFactory<ProductoFactory> */
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        // El slug se fija al crear y no cambia, para no romper enlaces compartidos.
        static::creating(function (Producto $producto) {
            if (blank($producto->slug)) {
                $producto->slug = static::slugLibre("{$producto->nombre} {$producto->codigo}");
            }

            $producto->created_by ??= Auth::id();
            $producto->updated_by ??= Auth::id();
        });

        static::updating(function (Producto $producto) {
            if (Auth::check()) {
                $producto->updated_by = Auth::id();
            }
        });
    }

    // Un producto eliminado conserva su slug; el que reutiliza su código recibe un número al final.
    private static function slugLibre(string $texto): string
    {
        $base = rtrim(Str::limit(Str::slug($texto), 170, ''), '-');
        $slug = $base;

        for ($numero = 2; static::withTrashed()->where('slug', $slug)->exists(); $numero++) {
            $slug = "{$base}-{$numero}";
        }

        return $slug;
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function imagenUrl(): Attribute
    {
        return Attribute::get(fn () => $this->imagen_path ? Storage::disk('public')->url($this->imagen_path) : null);
    }

    // % y _ se buscan tal cual, no como comodines.
    public static function patron(string $texto): string
    {
        return '%'.addcslashes($texto, '%_\\').'%';
    }

    /**
     * Productos que contienen el texto en alguna de las columnas.
     *
     * @param  Builder<Producto>  $consulta
     * @param  array<int, string>  $columnas
     */
    #[Scope]
    protected function conTexto(Builder $consulta, string $texto, array $columnas): void
    {
        $patron = static::patron($texto);

        $consulta->where(function (Builder $grupo) use ($patron, $columnas) {
            foreach ($columnas as $columna) {
                $grupo->orWhereRaw("{$columna} like ? escape ?", [$patron, '\\']);
            }
        });
    }

    /**
     * Datos que usan la tarjeta y la ficha pública. El precio no sale del panel.
     *
     * @return array<string, mixed>
     */
    public function paraVista(): array
    {
        return [
            'id' => $this->codigo,
            'slug' => $this->slug,
            'name' => $this->nombre,
            'brand' => $this->marca->nombre,
            'brandLogo' => $this->marca->logo_url,
            'system' => $this->sistema->nombre,
            'stock' => $this->en_stock,
            'oem' => $this->oem,
            'description' => $this->descripcion,
            'application' => $this->aplicacion,
            'image' => $this->imagen_url,
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    /**
     * @return Attribute<bool, never>
     */
    protected function enStock(): Attribute
    {
        return Attribute::get(fn () => $this->stock > 0);
    }

    /**
     * @return BelongsTo<Marca, $this>
     */
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }

    /**
     * @return BelongsTo<Sistema, $this>
     */
    public function sistema(): BelongsTo
    {
        return $this->belongsTo(Sistema::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }
}
