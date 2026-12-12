<?php

namespace Database\Factories;

use App\Models\CarruselImagen;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CarruselImagen>
 */
class CarruselImagenFactory extends Factory
{
    public function definition(): array
    {
        return [
            'imagen_path' => 'carrusel/'.fake()->unique()->lexify('????????').'.webp',
            'orden' => fake()->numberBetween(1, 50),
        ];
    }
}
