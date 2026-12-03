<?php

namespace App\Livewire\Admin;

use App\Models\Marca;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Marcas extends Component
{
    use WithFileUploads, WithPagination;

    private const POR_PAGINA = 7;

    public bool $formularioAbierto = false;

    #[Locked]
    public ?int $marcaId = null;

    #[Locked]
    public ?int $eliminarId = null;

    public string $nombre = '';

    /** @var TemporaryUploadedFile|null */
    public $logo = null;

    public ?string $aviso = null;

    public ?string $bloqueo = null;

    public function registrar(): void
    {
        $this->limpiar();
        $this->formularioAbierto = true;
    }

    public function editar(int $id): void
    {
        $marca = Marca::findOrFail($id);

        $this->limpiar();
        $this->marcaId = $marca->id;
        $this->nombre = $marca->nombre;
        $this->formularioAbierto = true;
    }

    // Avisa del formato o el peso apenas se elige el archivo.
    public function updatedLogo(): void
    {
        $this->validateOnly('logo', ['logo' => $this->reglasLogo(false)], $this->mensajes());
    }

    public function guardar(): void
    {
        $marca = $this->marcaId ? Marca::findOrFail($this->marcaId) : new Marca;
        $this->nombre = trim($this->nombre);

        $this->validate([
            'nombre' => ['required', 'string', 'max:100', $this->nombreLibre($marca)],
            'logo' => $this->reglasLogo(blank($marca->logo_path)),
        ], $this->mensajes());

        $anterior = $marca->logo_path;
        $marca->nombre = $this->nombre;

        if ($this->logo) {
            $marca->logo_path = $this->logo->store('marcas', 'public');
        }

        $marca->save();

        if ($this->logo && $anterior) {
            Storage::disk('public')->delete($anterior);
        }

        $this->cerrar();
        $this->aviso = $marca->wasRecentlyCreated ? 'Marca registrada.' : 'Marca actualizada.';
    }

    public function confirmarEliminacion(int $id): void
    {
        $marca = Marca::findOrFail($id);
        $this->limpiar();

        if ($this->bloqueo = $this->motivoDeBloqueo($marca)) {
            return;
        }

        $this->eliminarId = $marca->id;
    }

    public function eliminar(): void
    {
        $marca = Marca::findOrFail($this->eliminarId);
        $this->eliminarId = null;

        if ($this->bloqueo = $this->motivoDeBloqueo($marca)) {
            return;
        }

        $marca->delete();

        if ($marca->logo_path) {
            Storage::disk('public')->delete($marca->logo_path);
        }

        $this->aviso = 'Marca eliminada.';
    }

    public function cerrar(): void
    {
        $this->formularioAbierto = false;
        $this->limpiar();
    }

    public function render(): View
    {
        $consulta = fn () => Marca::withCount('productos')->orderBy('nombre')->paginate(self::POR_PAGINA);
        $marcas = $consulta();

        if ($marcas->isEmpty() && $marcas->currentPage() > 1) {
            $this->setPage($marcas->lastPage());
            $marcas = $consulta();
        }

        return view('livewire.admin.marcas', [
            'marcas' => $marcas,
            'enEdicion' => $this->marcaId ? Marca::find($this->marcaId) : null,
            'aEliminar' => $this->eliminarId ? Marca::find($this->eliminarId) : null,
        ]);
    }

    private function limpiar(): void
    {
        $this->reset(['marcaId', 'eliminarId', 'nombre', 'logo', 'aviso', 'bloqueo']);
        $this->resetValidation();
    }

    // Los productos eliminados siguen apuntando a su marca, así que también la retienen.
    private function motivoDeBloqueo(Marca $marca): ?string
    {
        $activos = $marca->productos()->count();

        if ($activos > 0) {
            return "No se puede eliminar: tiene {$activos} ".Str::plural('producto', $activos);
        }

        $eliminados = $marca->productos()->onlyTrashed()->count();

        if ($eliminados > 0) {
            return "No se puede eliminar: tiene {$eliminados} ".($eliminados === 1 ? 'producto eliminado' : 'productos eliminados');
        }

        return null;
    }

    // La dirección (slug) también es única: "Mann Filter" y "mann-filter" son la misma marca.
    private function nombreLibre(Marca $marca): Closure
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
    private function reglasLogo(bool $obligatorio): array
    {
        return [$obligatorio ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
    }

    /**
     * @return array<string, string>
     */
    private function mensajes(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre de la marca.',
            'nombre.max' => 'Máximo 100 caracteres.',
            'logo.required' => 'Sube el logo de la marca.',
            'logo.image' => 'El logo debe ser una imagen JPG, PNG o WEBP.',
            'logo.mimes' => 'El logo debe ser una imagen JPG, PNG o WEBP.',
            'logo.max' => 'El logo no puede pesar más de 5 MB.',
            'logo.uploaded' => 'No se pudo subir el archivo. Recuerda que el máximo es 5 MB.',
        ];
    }
}
