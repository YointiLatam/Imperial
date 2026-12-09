<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\ValidaMarcas;
use App\Models\Marca;
use App\Support\OptimizadorImagenes;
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
    use ValidaMarcas, WithFileUploads, WithPagination;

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

    /**
     * El acceso directo del inicio del panel abre el formulario con ?nuevo=1.
     */
    public function mount(): void
    {
        if (request()->boolean('nuevo')) {
            $this->registrar();
        }
    }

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
        $this->validateOnly('logo', ['logo' => $this->reglasLogo(false)], $this->mensajesDeMarca('nombre', 'logo'));
    }

    public function guardar(): void
    {
        $marca = $this->marcaId ? Marca::findOrFail($this->marcaId) : new Marca;
        $this->nombre = trim($this->nombre);

        $this->validate([
            'nombre' => ['required', 'string', 'max:100', $this->nombreDeMarcaLibre($marca)],
            'logo' => $this->reglasLogo(blank($marca->logo_path)),
        ], $this->mensajesDeMarca('nombre', 'logo'));

        $anterior = $marca->logo_path;
        $marca->nombre = $this->nombre;

        if ($this->logo) {
            $marca->logo_path = app(OptimizadorImagenes::class)->guardar($this->logo, 'marcas', config('imperial.imagenes.logo'));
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
            return "No se puede eliminar: tiene {$eliminados} ".($eliminados === 1 ? 'producto eliminado' : 'productos eliminados')
                .' en la papelera de Productos. Elimínalos definitivamente para poder borrar la marca.';
        }

        return null;
    }
}
