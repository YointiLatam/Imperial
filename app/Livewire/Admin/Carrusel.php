<?php

namespace App\Livewire\Admin;

use App\Models\CarruselImagen;
use App\Support\OptimizadorImagenes;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Imágenes del carrusel del inicio: se suben, se ordenan y se eliminan.
 */
class Carrusel extends Component
{
    use WithFileUploads;

    /** @var TemporaryUploadedFile|null */
    public $imagen = null;

    #[Locked]
    public ?int $eliminarId = null;

    public ?string $aviso = null;

    // Avisa del formato o el peso apenas se elige el archivo.
    public function updatedImagen(): void
    {
        $this->validateOnly('imagen', $this->reglas(), $this->mensajes());
    }

    public function subir(): void
    {
        $this->validate($this->reglas(), $this->mensajes());

        CarruselImagen::create([
            'imagen_path' => app(OptimizadorImagenes::class)->guardar($this->imagen, 'carrusel', config('imperial.imagenes.carrusel')),
            'orden' => (int) CarruselImagen::max('orden') + 1,
        ]);

        $this->reset('imagen');
        $this->aviso = 'Imagen agregada al carrusel.';
    }

    /**
     * Cambia la imagen de lugar con la anterior (-1) o la siguiente (+1).
     */
    public function mover(int $id, int $direccion): void
    {
        $imagenes = CarruselImagen::enOrden()->get()->values();
        $posicion = $imagenes->search(fn (CarruselImagen $imagen) => $imagen->id === $id);
        $destino = $posicion === false ? null : $posicion + ($direccion < 0 ? -1 : 1);

        if ($destino === null || ! $imagenes->has($destino)) {
            return;
        }

        [$imagenes[$posicion], $imagenes[$destino]] = [$imagenes[$destino], $imagenes[$posicion]];

        DB::transaction(function () use ($imagenes) {
            $imagenes->each(fn (CarruselImagen $imagen, int $indice) => $imagen->update(['orden' => $indice + 1]));
        });

        $this->aviso = 'Orden actualizado.';
    }

    public function confirmarEliminacion(int $id): void
    {
        $this->eliminarId = CarruselImagen::findOrFail($id)->id;
        $this->aviso = null;
    }

    public function eliminar(): void
    {
        $imagen = CarruselImagen::findOrFail($this->eliminarId);
        $this->eliminarId = null;

        $imagen->delete();
        Storage::disk('public')->delete($imagen->imagen_path);

        $this->aviso = 'Imagen eliminada del carrusel.';
    }

    public function cerrar(): void
    {
        $this->eliminarId = null;
    }

    public function render(): View
    {
        return view('livewire.admin.carrusel', [
            'imagenes' => CarruselImagen::enOrden()->get(),
            'aEliminar' => $this->eliminarId ? CarruselImagen::find($this->eliminarId) : null,
        ]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function reglas(): array
    {
        return ['imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192']];
    }

    /**
     * @return array<string, string>
     */
    private function mensajes(): array
    {
        return [
            'imagen.required' => 'Elige una imagen.',
            'imagen.image' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.mimes' => 'La imagen debe ser JPG, PNG o WEBP.',
            'imagen.max' => 'La imagen no puede pesar más de 8 MB.',
            'imagen.uploaded' => 'No se pudo subir el archivo. Recuerda que el máximo es 8 MB.',
        ];
    }
}
