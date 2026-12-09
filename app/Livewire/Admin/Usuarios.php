<?php

namespace App\Livewire\Admin;

use App\Enums\Role;
use App\Models\User;
use App\Rules\UsuarioSinRepetir;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Usuarios extends Component
{
    use WithPagination;

    private const POR_PAGINA = 7;

    // '' los activos, 'eliminados' la papelera.
    #[Url(as: 'ver', except: '')]
    public string $vista = '';

    public bool $formularioAbierto = false;

    #[Locked]
    public ?int $usuarioId = null;

    #[Locked]
    public ?int $eliminarId = null;

    public string $nombres = '';

    public string $apellidos = '';

    public string $dni = '';

    public string $email = '';

    public string $telefono = '';

    public string $password = '';

    public string $role = '';

    public ?string $aviso = null;

    // Se ejecuta en cada petición de Livewire, no solo al cargar la página.
    public function boot(): void
    {
        $this->authorize('viewAny', User::class);
    }

    public function mostrar(string $vista): void
    {
        $this->vista = $vista === 'eliminados' ? 'eliminados' : '';
        $this->eliminarId = null;
        $this->limpiarFormulario();
        $this->resetPage();
    }

    // Recupera la cuenta: vuelve a poder ingresar y su DNI y correo dejan de estar bloqueados.
    public function restaurar(int $id): void
    {
        $usuario = User::onlyTrashed()->findOrFail($id);
        $this->authorize('restore', $usuario);

        $usuario->restore();
        $this->aviso = "Usuario {$usuario->nombre_completo} restaurado.";
    }

    public function registrar(): void
    {
        $this->limpiarFormulario();
        $this->formularioAbierto = true;
    }

    public function editar(int $id): void
    {
        $usuario = User::findOrFail($id);
        $this->authorize('update', $usuario);

        $this->limpiarFormulario();
        $this->usuarioId = $usuario->id;
        $this->fill($usuario->only(['nombres', 'apellidos', 'dni', 'email', 'telefono']));
        $this->role = $usuario->role->value;
        $this->formularioAbierto = true;
    }

    public function guardar(): void
    {
        $usuario = $this->usuarioId ? User::findOrFail($this->usuarioId) : new User;
        $this->authorize($usuario->exists ? 'update' : 'create', $usuario->exists ? $usuario : User::class);

        $this->nombres = trim($this->nombres);
        $this->apellidos = trim($this->apellidos);
        $this->dni = trim($this->dni);
        $this->email = mb_strtolower(trim($this->email));
        $this->telefono = trim($this->telefono);

        $datos = $this->validate($this->reglas($usuario), $this->mensajes());

        if (blank($datos['password'])) {
            unset($datos['password']);
        }

        $usuario->fill($datos)->save();

        $this->aviso = $this->usuarioId ? 'Usuario actualizado.' : 'Usuario registrado.';

        // Los nuevos quedan al final de la lista de activos.
        if (! $this->usuarioId) {
            $this->vista = '';
            $this->setPage((int) ceil(User::count() / self::POR_PAGINA));
        }

        $this->cerrar();
    }

    public function confirmarEliminacion(int $id): void
    {
        $usuario = User::findOrFail($id);
        $this->authorize('delete', $usuario);

        $this->aviso = null;
        $this->eliminarId = $usuario->id;
    }

    public function eliminar(): void
    {
        $usuario = User::findOrFail($this->eliminarId);
        $this->authorize('delete', $usuario);

        $usuario->delete();

        $this->aviso = 'Usuario eliminado. Puedes restaurarlo desde la papelera.';
        $this->eliminarId = null;
    }

    public function cerrar(): void
    {
        $this->formularioAbierto = false;
        $this->eliminarId = null;
        $this->limpiarFormulario(conservarAviso: true);
    }

    public function render(): View
    {
        $enPapelera = $this->vista === 'eliminados';
        $consulta = fn () => User::query()
            ->when($enPapelera, fn ($consulta) => $consulta->onlyTrashed()->latest('deleted_at'))
            ->orderBy('id')->paginate(self::POR_PAGINA);
        $usuarios = $consulta();

        // Al eliminar el último de una página se vuelve a la anterior.
        if ($usuarios->isEmpty() && $usuarios->currentPage() > 1) {
            $this->setPage($usuarios->lastPage());
            $usuarios = $consulta();
        }

        return view('livewire.admin.usuarios', [
            'usuarios' => $usuarios,
            'enPapelera' => $enPapelera,
            'totalEliminados' => User::onlyTrashed()->count(),
            'aEliminar' => $this->eliminarId ? User::find($this->eliminarId) : null,
            'roles' => Role::cases(),
        ]);
    }

    private function limpiarFormulario(bool $conservarAviso = false): void
    {
        $this->reset(['usuarioId', 'nombres', 'apellidos', 'dni', 'email', 'telefono', 'password', 'role']);
        $this->resetValidation();

        if (! $conservarAviso) {
            $this->aviso = null;
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function reglas(User $usuario): array
    {
        $esPropio = $usuario->is(auth()->user());

        return [
            'nombres' => ['required', 'string', 'min:3', 'max:100'],
            'apellidos' => ['required', 'string', 'min:3', 'max:100'],
            'dni' => ['required', 'digits:8', new UsuarioSinRepetir('dni', 'DNI', $usuario)],
            'email' => ['required', 'email', 'max:255', new UsuarioSinRepetir('email', 'correo', $usuario)],
            'telefono' => ['required', 'string', 'max:20'],
            'password' => [$usuario->exists ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => [
                'required',
                Rule::enum(Role::class),
                function (string $campo, mixed $valor, Closure $fallar) use ($usuario, $esPropio) {
                    if ($esPropio && $valor !== $usuario->role->value) {
                        $fallar('No puedes cambiar tu propio tipo de usuario.');
                    }
                },
            ],
        ];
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
            'password.required' => 'Escribe una contraseña.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'role.required' => 'Selecciona el tipo de usuario.',
            'role.Illuminate\Validation\Rules\Enum' => 'El tipo de usuario no es válido.',
            'role.enum' => 'El tipo de usuario no es válido.',
        ];
    }
}
