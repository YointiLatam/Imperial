<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Rules\UsuarioSinRepetir;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Perfil extends Component
{
    public string $nombres = '';

    public string $apellidos = '';

    public string $dni = '';

    public string $email = '';

    public string $telefono = '';

    public string $password_actual = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $guardado = false;

    public function mount(): void
    {
        $this->cargar();
    }

    public function guardar(): void
    {
        $usuario = $this->usuario();
        $this->guardado = false;

        $this->nombres = trim($this->nombres);
        $this->apellidos = trim($this->apellidos);
        $this->dni = trim($this->dni);
        $this->email = mb_strtolower(trim($this->email));
        $this->telefono = trim($this->telefono);

        // Solo se validan y guardan los campos permitidos para el rol: lo demás
        // que llegue en la petición se ignora.
        $datos = $this->validate($this->reglas($usuario), $this->mensajes());

        unset($datos['password_actual']);

        if (blank($datos['password'] ?? null)) {
            unset($datos['password']);
        }

        $usuario->fill($datos)->save();

        $this->cargar();
        $this->guardado = true;
        $this->dispatch('perfil-actualizado', nombre: $usuario->nombre_completo);
    }

    public function cancelar(): void
    {
        $this->cargar();
    }

    public function render(): View
    {
        return view('livewire.admin.perfil', ['usuario' => $this->usuario()]);
    }

    private function usuario(): User
    {
        return auth()->user();
    }

    private function cargar(): void
    {
        $this->fill($this->usuario()->only(['nombres', 'apellidos', 'dni', 'email', 'telefono']));
        $this->reset(['password_actual', 'password', 'password_confirmation', 'guardado']);
        $this->resetValidation();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function reglas(User $usuario): array
    {
        $reglas = [
            'email' => ['required', 'email', 'max:255', new UsuarioSinRepetir('email', 'correo', $usuario)],
            'telefono' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if (filled($this->password)) {
            $reglas['password_actual'] = ['required', 'current_password'];
        }

        if ($usuario->isAdministrador()) {
            $reglas += [
                'nombres' => ['required', 'string', 'min:3', 'max:100'],
                'apellidos' => ['required', 'string', 'min:3', 'max:100'],
                'dni' => ['required', 'digits:8', new UsuarioSinRepetir('dni', 'DNI', $usuario)],
            ];
        }

        return $reglas;
    }

    /**
     * @return array<string, string>
     */
    private function mensajes(): array
    {
        return [
            'nombres.required' => 'Escribe los nombres.',
            'nombres.min' => 'Escribe al menos 3 caracteres.',
            'nombres.max' => 'Máximo 100 caracteres.',
            'apellidos.required' => 'Escribe los apellidos.',
            'apellidos.min' => 'Escribe al menos 3 caracteres.',
            'apellidos.max' => 'Máximo 100 caracteres.',
            'dni.required' => 'Escribe el DNI.',
            'dni.digits' => 'El DNI debe tener 8 dígitos.',
            'email.required' => 'Escribe el correo.',
            'email.email' => 'Ingresa un correo válido, por ejemplo nombre@correo.com.',
            'email.max' => 'El correo es demasiado largo.',
            'telefono.required' => 'Escribe el teléfono.',
            'telefono.max' => 'Máximo 20 caracteres.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación no coincide.',
            'password_actual.required' => 'Escribe tu contraseña actual.',
            'password_actual.current_password' => 'La contraseña actual no es correcta.',
        ];
    }
}
