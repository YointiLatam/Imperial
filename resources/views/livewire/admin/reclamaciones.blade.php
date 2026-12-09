@use(App\Models\Reclamacion)

<div class="users-wrapper">
    <main class="users-main">
        <p class="profile-breadcrumb"><a href="{{ route('admin.inicio') }}">Inicio</a> / Reclamaciones</p>

        <div class="users-heading">
            <div>
                <h1>Libro de Reclamaciones</h1>
                <p>Hay que responder cada hoja en un máximo de {{ Reclamacion::DIAS_HABILES_RESPUESTA }} días hábiles. La respuesta se envía al correo del cliente.</p>
            </div>
            <a class="profile-secondary" href="{{ route('reclamaciones.create') }}" target="_blank" rel="noopener">Ver formulario público</a>
        </div>

        <div class="products-filters" role="search" aria-label="Filtrar reclamaciones">
            <label class="products-search">Buscar
                <input wire:model.live.debounce.300ms="buscar" name="buscar" type="search" placeholder="N.° de hoja, nombre, documento o correo" autocomplete="off" maxlength="120">
            </label>
            <label>Estado
                <select wire:model.live="estado" name="estado">
                    <option value="pendientes">Pendientes ({{ $pendientes }})</option>
                    <option value="respondidas">Respondidas</option>
                    <option value="todas">Todas</option>
                </select>
            </label>
        </div>

        @if ($aviso)
            <p class="reclamos-aviso" role="status">{{ $aviso }}</p>
        @endif

        <div class="users-table-card" wire:loading.delay.class="esta-cargando" wire:loading.delay.attr="aria-busy" wire:target="buscar,estado,gotoPage,previousPage,nextPage">
            <div class="users-table-scroll">
                <table class="users-table">
                    <caption class="sr-only">Hojas de reclamación</caption>
                    <thead>
                        <tr>
                            @foreach (['N.° de hoja', 'Fecha', 'Cliente', 'Tipo', 'Responder hasta', 'Estado', 'Acciones'] as $columna)
                                <th scope="col">{{ $columna }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reclamaciones as $reclamacion)
                            <tr wire:key="reclamacion-{{ $reclamacion->id }}">
                                <td><strong>{{ $reclamacion->codigo }}</strong></td>
                                <td>{{ $reclamacion->created_at->timezone('America/Lima')->format('d/m/Y') }}</td>
                                <td>{{ $reclamacion->nombre_completo }}</td>
                                <td>{{ Reclamacion::TIPOS[$reclamacion->tipo] ?? $reclamacion->tipo }}</td>
                                <td>{{ $reclamacion->respondida ? '—' : $reclamacion->fecha_limite->format('d/m/Y') }}</td>
                                <td>
                                    @if ($reclamacion->respondida)
                                        <span class="reclamo-estado respondida">Respondida</span>
                                    @elseif ($reclamacion->vencida)
                                        <span class="reclamo-estado vencida">Plazo vencido</span>
                                    @else
                                        <span class="reclamo-estado pendiente">Pendiente</span>
                                    @endif
                                </td>
                                <td class="user-actions">
                                    <button type="button" class="user-action" wire:click="abrir({{ $reclamacion->id }})" title="{{ $reclamacion->respondida ? 'Ver' : 'Ver y responder' }}" aria-label="{{ $reclamacion->respondida ? 'Ver' : 'Ver y responder' }} la hoja {{ $reclamacion->codigo }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">{{ match ($estado) {
                                'pendientes' => 'No hay reclamaciones pendientes.',
                                'respondidas' => 'Todavía no hay reclamaciones respondidas.',
                                default => 'Todavía no se ha registrado ninguna reclamación.',
                            } }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.paginacion :paginador="$reclamaciones" nombre="hojas" vacio="Sin resultados" />
        </div>
    </main>

    @if ($abierta)
        {{-- wire:ignore.self conserva el atributo "open" que añade showModal(). --}}
        <dialog class="user-dialog reclamo-dialog" wire:key="reclamacion-{{ $abierta->id }}" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="reclamo-dialog-title">
            <button type="button" class="user-dialog-close" wire:click="cerrar" aria-label="Cerrar">×</button>
            <div class="user-dialog-heading">
                <span></span>
                <h2 id="reclamo-dialog-title">Hoja N.° {{ $abierta->codigo }}</h2>
                <p>
                    @if ($abierta->respondida)
                        Respondida por {{ $abierta->respondidoPor?->nombre_completo ?? 'un usuario eliminado' }}.
                    @else
                        Responder a más tardar el {{ $abierta->fecha_limite->format('d/m/Y') }}.
                    @endif
                </p>
            </div>

            <x-reclamacion-hoja :reclamacion="$abierta" />

            @unless ($abierta->respondida)
                <form wire:submit="responder" class="reclamo-respuesta" novalidate>
                    <label>Respuesta para el cliente
                        <textarea wire:model="respuesta" rows="5" maxlength="3000" placeholder="Explica qué acciones se tomaron" @error('respuesta') aria-invalid="true" @enderror></textarea>
                        @error('respuesta')<span class="profile-field-hint">{{ $message }}</span>@enderror
                    </label>
                    <p>Se enviará a {{ $abierta->email }} y ya no se podrá modificar.</p>
                    <div class="user-dialog-actions">
                        <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                        <button type="submit" class="profile-save" wire:loading.attr="disabled" wire:target="responder">Enviar respuesta</button>
                    </div>
                </form>
            @endunless
        </dialog>
    @endif
</div>
