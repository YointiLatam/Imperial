<?php

namespace App\Enums;

enum Role: string
{
    case Administrador = 'administrador';
    case Trabajador = 'trabajador';

    public function label(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Trabajador => 'Trabajador',
        };
    }
}
