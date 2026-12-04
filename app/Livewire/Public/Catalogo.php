<?php

namespace App\Livewire\Public;

use App\Models\Marca;
use App\Models\Producto;
use App\Models\Sistema;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * "Encuentra tu repuesto": filtra y pagina sin recargar el inicio.
 */
class Catalogo extends Component
{
    use WithPagination;

    private const POR_PAGINA = 6;

    private const FILTROS = ['buscar', 'sistema', 'marca', 'oem'];

    #[Url(as: 'pieza', except: '')]
    public string $buscar = '';

    #[Url(except: '')]
    public string $sistema = '';

    #[Url(except: '')]
    public string $marca = '';

    #[Url(except: '')]
    public string $oem = '';

    public function updated(string $propiedad): void
    {
        if (in_array($propiedad, self::FILTROS, true)) {
            $this->resetPage();
        }
    }

    public function limpiarFiltros(): void
    {
        $this->reset(self::FILTROS);
        $this->resetPage();
    }

    public function render(): View
    {
        $consulta = fn () => $this->filtrados()->with(['marca', 'sistema'])
            ->orderBy('nombre')->orderBy('id')->paginate(self::POR_PAGINA);
        $productos = $consulta();

        // Una dirección con una página que ya no existe muestra la última.
        if ($productos->isEmpty() && $productos->currentPage() > 1) {
            $this->setPage($productos->lastPage());
            $productos = $consulta();
        }

        return view('livewire.public.catalogo', [
            'productos' => $productos,
            'sistemas' => Sistema::orderBy('nombre')->get(),
            // Solo las marcas que tienen algo que mostrar.
            'marcas' => Marca::has('productos')->orderBy('nombre')->get(),
            'hayFiltros' => collect($this->only(self::FILTROS))->contains(fn (string $valor) => $valor !== ''),
        ]);
    }

    /**
     * @return Builder<Producto>
     */
    private function filtrados(): Builder
    {
        $texto = trim($this->buscar);
        $oem = trim($this->oem);

        return Producto::query()
            ->when($texto !== '', fn (Builder $consulta) => $consulta->where(function (Builder $grupo) use ($texto) {
                $grupo->conTexto($texto, ['nombre', 'codigo', 'oem', 'aplicacion'])
                    ->orWhereHas('marca', fn (Builder $marca) => $marca->whereRaw('nombre like ? escape ?', [Producto::patron($texto), '\\']));
            }))
            ->when($oem !== '', fn (Builder $consulta) => $consulta->conTexto($oem, ['oem']))
            ->when($this->sistema !== '', fn (Builder $consulta) => $consulta->where('sistema_id', (int) $this->sistema))
            ->when($this->marca !== '', fn (Builder $consulta) => $consulta->where('marca_id', (int) $this->marca));
    }
}
