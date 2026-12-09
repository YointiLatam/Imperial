<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * La base no permite repetir DNI ni correo, tampoco los de usuarios eliminados.
 */
class UsuarioSinRepetir implements ValidationRule
{
    public function __construct(
        private string $columna,
        private string $nombre,
        private User $usuario,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $otro = User::withTrashed()->where($this->columna, $value)->whereKeyNot($this->usuario->id ?? 0)->first();

        if ($otro) {
            $fail($otro->trashed()
                ? "Este {$this->nombre} pertenece a un usuario eliminado. Puedes restaurarlo desde la papelera."
                : "Ya existe un usuario con este {$this->nombre}.");
        }
    }
}
