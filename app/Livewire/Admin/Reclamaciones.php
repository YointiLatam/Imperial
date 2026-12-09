<?php

namespace App\Livewire\Admin;

use App\Mail\ReclamacionRespondida;
use App\Models\Reclamacion;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

/**
 * Libro de Reclamaciones: revisar y responder. Solo el administrador.
 */
class Reclamaciones extends Component
{
    use WithPagination;

    private const POR_PAGINA = 10;

    #[Url(except: 'pendientes')]
    public string $estado = 'pendientes';

    #[Url(as: 'buscar', except: '')]
    public string $buscar = '';

    #[Locked]
    public ?int $abiertaId = null;

    public string $respuesta = '';

    public ?string $aviso = null;

    // Se ejecuta en cada petición de Livewire, no solo al cargar la página.
    public function boot(): void
    {
        abort_unless(auth()->user()?->isAdministrador(), 403);
    }

    public function updated(string $propiedad): void
    {
        if (in_array($propiedad, ['estado', 'buscar'], true)) {
            $this->resetPage();
        }
    }

    public function abrir(int $id): void
    {
        $this->abiertaId = Reclamacion::findOrFail($id)->id;
        $this->respuesta = '';
        $this->aviso = null;
        $this->resetValidation();
    }

    public function cerrar(): void
    {
        $this->reset(['abiertaId', 'respuesta']);
        $this->resetValidation();
    }

    public function responder(): void
    {
        $reclamacion = Reclamacion::findOrFail($this->abiertaId);

        if ($reclamacion->respondida) {
            $this->cerrar();

            return;
        }

        $this->respuesta = trim($this->respuesta);
        $this->validate(
            ['respuesta' => ['required', 'string', 'min:10', 'max:3000']],
            [
                'respuesta.required' => 'Escribe la respuesta para el cliente.',
                'respuesta.min' => 'La respuesta es muy corta; explica qué acciones se tomaron.',
                'respuesta.max' => 'Máximo 3000 caracteres.',
            ],
        );

        $reclamacion->responder($this->respuesta, auth()->user());

        try {
            Mail::to($reclamacion->email)->send(new ReclamacionRespondida($reclamacion));
            $this->aviso = "Respuesta enviada a {$reclamacion->email}.";
        } catch (Throwable $error) {
            Log::error('No se pudo enviar la respuesta del reclamo '.$reclamacion->codigo, ['error' => $error->getMessage()]);
            $this->aviso = "La respuesta quedó registrada, pero no se pudo enviar el correo a {$reclamacion->email}. Comunícate con el cliente por otro medio.";
        }

        $this->cerrar();
    }

    public function render(): View
    {
        $texto = trim($this->buscar);

        $reclamaciones = Reclamacion::query()
            ->when($this->estado === 'pendientes', fn (Builder $consulta) => $consulta->whereNull('respondido_at'))
            ->when($this->estado === 'respondidas', fn (Builder $consulta) => $consulta->whereNotNull('respondido_at'))
            ->when($texto !== '', fn (Builder $consulta) => $consulta->where(function (Builder $grupo) use ($texto) {
                $patron = '%'.addcslashes($texto, '%_\\').'%';
                foreach (['codigo', 'nombres', 'apellidos', 'numero_documento', 'email'] as $columna) {
                    $grupo->orWhere($columna, 'like', $patron);
                }
            }))
            // Lo más urgente primero: las pendientes más antiguas.
            ->orderByRaw('respondido_at is null desc')
            ->orderBy($this->estado === 'pendientes' ? 'created_at' : 'id', $this->estado === 'pendientes' ? 'asc' : 'desc')
            ->paginate(self::POR_PAGINA);

        return view('livewire.admin.reclamaciones', [
            'reclamaciones' => $reclamaciones,
            'pendientes' => Reclamacion::whereNull('respondido_at')->count(),
            'abierta' => $this->abiertaId ? Reclamacion::with('respondidoPor')->find($this->abiertaId) : null,
        ]);
    }
}
