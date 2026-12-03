<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\ValidaMarcas;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Sistema;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Productos extends Component
{
    use ValidaMarcas, WithFileUploads, WithPagination;

    private const POR_PAGINA = 7;

    private const CAMPOS = ['nombre', 'marca_id', 'sistema_id', 'codigo', 'oem', 'precio', 'stock', 'descripcion', 'aplicacion'];

    public bool $formularioAbierto = false;

    public bool $marcaAbierta = false;

    #[Locked]
    public ?int $productoId = null;

    #[Locked]
    public ?int $eliminarId = null;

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
            $producto->imagen_path = $this->imagen->store('productos', 'public');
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
            'logo_path' => $this->marcaLogo->store('marcas', 'public'),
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
        $this->aviso = 'Producto eliminado.';
    }

    public function cerrar(): void
    {
        $this->formularioAbierto = false;
        $this->limpiar();
    }

    public function render(): View
    {
        $consulta = fn () => Producto::with(['marca', 'sistema'])->orderBy('id')->paginate(self::POR_PAGINA);
        $productos = $consulta();

        if ($productos->isEmpty() && $productos->currentPage() > 1) {
            $this->setPage($productos->lastPage());
            $productos = $consulta();
        }

        return view('livewire.admin.productos', [
            'productos' => $productos,
            'marcas' => $this->formularioAbierto ? Marca::orderBy('nombre')->get() : collect(),
            'sistemas' => $this->formularioAbierto ? Sistema::orderBy('nombre')->get() : collect(),
            'enEdicion' => $this->productoId ? Producto::find($this->productoId) : null,
            'aEliminar' => $this->eliminarId ? Producto::find($this->eliminarId) : null,
        ]);
    }

    private function limpiar(): void
    {
        $this->reset([...self::CAMPOS, 'productoId', 'eliminarId', 'imagen', 'aviso']);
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
