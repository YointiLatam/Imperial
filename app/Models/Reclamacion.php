<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\ReclamacionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Hoja del Libro de Reclamaciones virtual.
 *
 * @property Carbon $created_at
 * @property Carbon|null $respondido_at
 */
#[Fillable([
    'nombres', 'apellidos', 'tipo_documento', 'numero_documento', 'domicilio', 'telefono', 'email',
    'menor_de_edad', 'apoderado', 'tipo_bien', 'monto', 'descripcion_bien', 'tipo', 'detalle', 'pedido', 'ip',
])]
class Reclamacion extends Model
{
    /** @use HasFactory<ReclamacionFactory> */
    use HasFactory;

    protected $table = 'reclamaciones';

    /** Plazo de respuesta: 15 días hábiles (art. 24 del Código, modificado por la Ley 31435). */
    public const DIAS_HABILES_RESPUESTA = 15;

    public const ZONA_HORARIA = 'America/Lima';

    public const TIPOS = [
        'reclamo' => 'Reclamo',
        'queja' => 'Queja',
    ];

    public const DEFINICIONES = [
        'reclamo' => 'Disconformidad relacionada con los productos o servicios.',
        'queja' => 'Disconformidad no relacionada con los productos o servicios; o malestar o descontento respecto a la atención al público.',
    ];

    public const TIPOS_BIEN = [
        'producto' => 'Producto',
        'servicio' => 'Servicio',
    ];

    public const TIPOS_DOCUMENTO = [
        'DNI' => 'DNI',
        'CE' => 'Carné de extranjería',
        'PAS' => 'Pasaporte',
        'RUC' => 'RUC',
    ];

    /**
     * Guarda la hoja con el siguiente número del año, sin repetir aunque
     * lleguen dos reclamos a la vez.
     *
     * @param  array<string, mixed>  $datos
     */
    public static function registrar(array $datos): self
    {
        return DB::transaction(function () use ($datos) {
            $anio = (int) now(self::ZONA_HORARIA)->year;
            $numero = (int) static::where('anio', $anio)->lockForUpdate()->max('numero') + 1;

            $reclamacion = new static($datos);
            $reclamacion->anio = $anio;
            $reclamacion->numero = $numero;
            $reclamacion->codigo = sprintf('%d-%06d', $anio, $numero);
            $reclamacion->save();

            return $reclamacion;
        });
    }

    public function responder(string $respuesta, User $usuario): void
    {
        $this->respuesta = $respuesta;
        $this->respondido_at = now();
        $this->respondidoPor()->associate($usuario);
        $this->save();
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function respondidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'respondido_por');
    }

    protected function nombreCompleto(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->nombres} {$this->apellidos}"));
    }

    protected function respondida(): Attribute
    {
        return Attribute::get(fn () => $this->respondido_at !== null);
    }

    /**
     * Último día para responder: 15 días hábiles (lunes a viernes) desde que se registró.
     */
    protected function fechaLimite(): Attribute
    {
        return Attribute::get(function () {
            // Se cuenta en hora de Perú: un reclamo de las 11 p. m. es de ese día, no del siguiente.
            $fecha = CarbonImmutable::parse($this->created_at)->timezone(self::ZONA_HORARIA)->startOfDay();
            $dias = 0;

            while ($dias < self::DIAS_HABILES_RESPUESTA) {
                $fecha = $fecha->addDay();
                if (! $fecha->isWeekend()) {
                    $dias++;
                }
            }

            return $fecha;
        });
    }

    protected function vencida(): Attribute
    {
        return Attribute::get(fn () => ! $this->respondida && now(self::ZONA_HORARIA)->startOfDay()->greaterThan($this->fecha_limite));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'menor_de_edad' => 'boolean',
            'monto' => 'decimal:2',
            'respondido_at' => 'datetime',
        ];
    }
}
