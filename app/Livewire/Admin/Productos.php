<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\ValidaMarcas;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Sistema;
use App\Support\OptimizadorImagenes;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Productos extends Component
{
    use ValidaMarcas, WithFileUploads, WithPagination;

    private const POR_PAGINA = 7;

    private const CAMPOS = ['nombre', 'marca_id', 'sistema_id', 'codigo', 'oem', 'precio', 'stock', 'descripcion', 'aplicacion'];

    private const FILTROS = ['buscar', 'sistema', 'marca', 'existencias', 'foto'];

    #[Url(as: 'buscar', except: '')]
    public string $buscar = '';

    #[Url(except: '')]
    public string $sistema = '';

    #[Url(except: '')]
    public string $marca = '';

    // '' todos, 'con' con stock, 'sin' sin stock.
    #[Url(as: 'stock', except: '')]
    public string $existencias = '';

    // '' los activos, 'eliminados' la papelera.
    #[Url(except: '')]
    public string $foto = '';

    #[Url(as: 'ver', except: '')]
    public string $vista = '';

    public bool $formularioAbierto = false;

    public bool $marcaAbierta = false;

    #[Locked]
    public ?int $productoId = null;

    #[Locked]
    public ?int $eliminarId = null;

    #[Locked]
    public ?int $verId = null;

    #[Locked]
    public ?int $definitivoId = null;

    public string $nombre = '';

    public string $marca_id = '';

    public string $sistema_id = '';

    public string $codigo = '';

    public string $oem = '';

    public string $precio = '';

    public string $stock = '';

    public string $descripcion = '';

    public string $aplicacion = '';

    /** @var TemporaryUploadedFile|null */
    public $imagen = null;

    public string $marcaNombre = '';

    /** @var TemporaryUploadedFile|null */
    public $marcaLogo = null;

    public ?string $aviso = null;

    public function updated(string $propiedad): void
    {
        if (in_array($propiedad, self::FILTROS, true)) {
            $this->resetPage();
        }
    }

    /**
     * Los accesos directos del inicio del panel abren el formulario con ?nuevo=1.
     */
    public function mount(): void
    {
        if (request()->boolean('nuevo')) {
            $this->registrar();
        }
    }

    public function mostrar(string $vista): void
    {
        $this->vista = $vista === 'eliminados' ? 'eliminados' : '';
        $this->limpiar();
        $this->resetPage();
    }

    public function limpiarFiltros(): void
    {
        $this->reset(self::FILTROS);
        $this->resetPage();
    }

    public function ver(int $id): void
    {
        $producto = Producto::findOrFail($id);

        $this->limpiar();
        $this->verId = $producto->id;
    }

    public function registrar(): void
    {
        $this->limpiar();
        $this->formularioAbierto = true;
    }

    public function editar(int $id): void
    {
        $producto = Producto::findOrFail($id);

        $this->limpiar();
        $this->productoId = $producto->id;

        foreach (self::CAMPOS as $campo) {
            $this->{$campo} = (string) $producto->{$campo};
        }

        $this->formularioAbierto = true;
    }

    // Avisa del formato o el peso apenas se elige el archivo.
    public function updatedImagen(): void
    {
        $this->validateOnly('imagen', ['imagen' => $this->reglasImagen(false)], $this->mensajes());
    }

    public function updatedMarcaLogo(): void
    {
        $this->validateOnly('marcaLogo', ['marcaLogo' => $this->reglasLogo(false)], $this->mensajesDeMarca('marcaNombre', 'marcaLogo'));
    }

    public function quitarImagen(): void
    {
        $this->reset('imagen');
        $this->resetValidation('imagen');
    }

    public function guardar(): void
    {
        $producto = $this->productoId ? Producto::findOrFail($this->productoId) : new Producto;

        foreach (self::CAMPOS as $campo) {
            $this->{$campo} = trim($this->{$campo});
        }

        $datos = $this->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'marca_id' => ['required', Rule::exists('marcas', 'id')],
            'sistema_id' => ['required', Rule::exists('sistemas', 'id')],
            // El código de un producto eliminado queda libre.
            'codigo' => ['required', 'string', 'max:50', Rule::unique('productos', 'codigo')->withoutTrashed()->ignore($producto->id)],
            'oem' => ['nullable', 'string', 'max:50'],
            'precio' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'descripcion' => ['nullable', 'string', 'max:1000'],
            'aplicacion' => ['nullable', 'string', 'max:255'],
            'imagen' => $this->reglasImagen(blank($producto->imagen_path)),
        ], $this->mensajes());

        unset($datos['imagen']);
        $anterior = $producto->imagen_path;
        $producto->fill(array_map(fn ($valor) => $valor === '' ? null : $valor, $datos));

        if ($this->imagen) {
            $producto->imagen_path = app(OptimizadorImagenes::class)->guardar($this->imagen, 'productos', config('imperial.imagenes.producto'));
        }

        $producto->save();

        if ($this->imagen && $anterior) {
            Storage::disk('public')->delete($anterior);
        }

        $nuevo = $producto->wasRecentlyCreated;
        $this->cerrar();
        $this->aviso = $nuevo ? 'Producto registrado.' : 'Producto actualizado.';

        if ($nuevo) {
            // El listado va por orden de registro: el nuevo queda en la última página.
            // Sin filtros, para que no quede oculto.
            $this->reset([...self::FILTROS, 'vista']);
            $this->setPage((int) ceil(Producto::count() / self::POR_PAGINA));
        }
    }

    public function registrarMarca(): void
    {
        $this->limpiarMarca();
        $this->marcaAbierta = true;
    }

    // Registro rápido desde el producto: la marca nueva queda seleccionada.
    public function guardarMarca(): void
    {
        $this->marcaNombre = trim($this->marcaNombre);

        $this->validate([
            'marcaNombre' => ['required', 'string', 'max:100', $this->nombreDeMarcaLibre(new Marca)],
            'marcaLogo' => $this->reglasLogo(true),
        ], $this->mensajesDeMarca('marcaNombre', 'marcaLogo'));

        $marca = Marca::create([
            'nombre' => $this->marcaNombre,
            'logo_path' => app(OptimizadorImagenes::class)->guardar($this->marcaLogo, 'marcas', config('imperial.imagenes.logo')),
        ]);

        $this->marca_id = (string) $marca->id;
        $this->resetValidation('marca_id');
        $this->cerrarMarca();
    }

    public function cerrarMarca(): void
    {
        $this->marcaAbierta = false;
        $this->limpiarMarca();
    }

    public function confirmarEliminacion(int $id): void
    {
        $producto = Producto::findOrFail($id);

        $this->limpiar();
        $this->eliminarId = $producto->id;
    }

    // Borrado lógico: la imagen se conserva junto con el registro.
    public function eliminar(): void
    {
        Producto::findOrFail($this->eliminarId)->delete();

        $this->eliminarId = null;
        $this->aviso = 'Producto eliminado. Puedes restaurarlo desde la papelera.';
    }

    public function restaurar(int $id): void
    {
        $producto = Producto::onlyTrashed()->findOrFail($id);
        $this->limpiar();

        // El código debe ser único entre los activos: otro producto pudo tomarlo.
        if (Producto::where('codigo', $producto->codigo)->exists()) {
            $this->aviso = "No se puede restaurar: el código {$producto->codigo} ya lo usa otro producto.";

            return;
        }

        $producto->restore();
        $this->aviso = "Producto {$producto->nombre} restaurado.";
    }

    public function confirmarEliminacionDefinitiva(int $id): void
    {
        $producto = Producto::onlyTrashed()->findOrFail($id);

        $this->limpiar();
        $this->definitivoId = $producto->id;
    }

    // Borra el registro y su imagen. No se puede deshacer.
    public function eliminarDefinitivamente(): void
    {
        $producto = Producto::onlyTrashed()->findOrFail($this->definitivoId);
        $this->definitivoId = null;

        $producto->forceDelete();

        if ($producto->imagen_path) {
            Storage::disk('public')->delete($producto->imagen_path);
        }

        $this->aviso = 'Producto eliminado definitivamente.';
    }

    public function cerrar(): void
    {
        $this->formularioAbierto = false;
        $this->limpiar();
    }

    public function render(): View
    {
        $consulta = fn () => $this->filtrados()->with(['marca', 'sistema'])
            ->when($this->enPapelera(), fn (Builder $consulta) => $consulta->onlyTrashed()->latest('deleted_at'))
            ->orderBy('id')->paginate(self::POR_PAGINA);
        $productos = $consulta();

        if ($productos->isEmpty() && $productos->currentPage() > 1) {
            $this->setPage($productos->lastPage());
            $productos = $consulta();
        }

        return view('livewire.admin.productos', [
            'productos' => $productos,
            'marcas' => Marca::orderBy('nombre')->get(),
            'sistemas' => Sistema::orderBy('nombre')->get(),
            'hayFiltros' => collect($this->only(self::FILTROS))->filter(fn (string $valor) => $valor !== '')->isNotEmpty(),
            'enVista' => $this->verId ? Producto::with(['marca', 'sistema'])->find($this->verId) : null,
            'enEdicion' => $this->productoId ? Producto::find($this->productoId) : null,
            'aEliminar' => $this->eliminarId ? Producto::find($this->eliminarId) : null,
            'aEliminarDefinitivo' => $this->definitivoId ? Producto::onlyTrashed()->find($this->definitivoId) : null,
            'enPapelera' => $this->enPapelera(),
            'totalEliminados' => Producto::onlyTrashed()->count(),
        ]);
    }

    private function enPapelera(): bool
    {
        return $this->vista === 'eliminados';
    }

    /**
     * @return Builder<Producto>
     */
    private function filtrados(): Builder
    {
        $texto = trim($this->buscar);

        return Producto::query()
            ->when($texto !== '', fn (Builder $consulta) => $consulta->conTexto($texto, ['nombre', 'codigo', 'oem', 'aplicacion']))
            ->when($this->sistema !== '', fn (Builder $consulta) => $consulta->where('sistema_id', (int) $this->sistema))
            ->when($this->marca !== '', fn (Builder $consulta) => $consulta->where('marca_id', (int) $this->marca))
            ->when($this->existencias === 'con', fn (Builder $consulta) => $consulta->where('stock', '>', 0))
            ->when($this->existencias === 'sin', fn (Builder $consulta) => $consulta->where('stock', 0))
            ->when($this->foto === 'con', fn (Builder $consulta) => $consulta->whereNotNull('imagen_path'))
            ->when($this->foto === 'sin', fn (Builder $consulta) => $consulta->whereNull('imagen_path'));
    }

    private function limpiar(): void
    {
        $this->reset([...self::CAMPOS, 'productoId', 'eliminarId', 'definitivoId', 'verId', 'imagen', 'aviso']);
        $this->cerrarMarca();
        $this->resetValidation();
    }

    private function limpiarMarca(): void
    {
        $this->reset(['marcaNombre', 'marcaLogo']);
        $this->resetValidation(['marcaNombre', 'marcaLogo']);
    }

    /**
     * @return array<int, string>
     */
    private function reglasImagen(bool $obligatoria): array
    {
        return [$obligatoria ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
    }

    /**
     * @return array<string, string>
     */
    private function mensajes(): array
    {
        return [
            'nombre.required' => 'Escribe el nombre del producto.',
            'nombre.max' => 'Máximo 150 caracteres.',
            'marca_id.required' => 'Elige una marca.',
            'marca_id.exists' => 'Elige una marca de la lista.',
            'sistema_id.required' => 'Elige un sistema.',
            'sistema_id.exists' => 'Elige un sistema de la lista.',
            'codigo.required' => 'Escribe el código.',
            'codigo.max' => 'Máximo 50 caracteres.',
            'codigo.unique' => 'Ya existe un producto con este código.',
            'oem.max' => 'Máximo 50 caracteres.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.decimal' => 'Usa como máximo 2 decimales.',
            'precio.min' => 'El precio no puede ser negativo.',
            'precio.max' => 'El precio es demasiado alto.',
            'stock.required' => 'Escribe el stock (puede ser 0).',
            'stock.integer' => 'El stock debe ser un número entero.',
            'stock.min' => 'El stock no puede ser negativo.',
            'stock.max' => 'El stock es demasiado alto.',
            'descripcion.max' => 'Máximo 1000 caracteres.',
            'aplicacion.max' => 'Máximo 255 caracteres.',
            'imagen.required' => 'Sube la imagen del producto.',
            'imagen.image' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen no puede pesar más de 5 MB.',
            'imagen.uploaded' => 'No se pudo subir el archivo. Recuerda que el máximo es 5 MB.',
        ];
    }
}
