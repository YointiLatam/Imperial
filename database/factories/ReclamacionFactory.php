<?php

namespace Database\Factories;

use App\Models\Reclamacion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reclamacion>
 */
class ReclamacionFactory extends Factory
{
    private static int $numero = 0;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $numero = ++self::$numero;
        $anio = (int) now()->year;

        return [
            'anio' => $anio,
            'numero' => $numero,
            'codigo' => sprintf('%d-%06d', $anio, $numero),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName(),
            'tipo_documento' => 'DNI',
            'numero_documento' => fake()->numerify('########'),
            'domicilio' => fake()->address(),
            'telefono' => fake()->numerify('9########'),
            'email' => fake()->safeEmail(),
            'menor_de_edad' => false,
            'apoderado' => null,
            'tipo_bien' => 'producto',
            'monto' => fake()->randomFloat(2, 50, 2000),
            'descripcion_bien' => 'Compresora de aire WABCO',
            'tipo' => 'reclamo',
            'detalle' => fake()->paragraph(),
            'pedido' => 'Cambio del producto.',
        ];
    }

    public function respondida(): static
    {
        return $this->state(fn () => [
            'respuesta' => 'Se realizó el cambio del producto.',
            'respondido_at' => now(),
        ]);
    }
}
