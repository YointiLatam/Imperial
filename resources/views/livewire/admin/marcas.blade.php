<div class="users-wrapper">
    <main class="users-main">
        <p class="profile-breadcrumb"><a href="{{ route('admin.inicio') }}">Inicio</a> / Marcas</p>

        <div class="users-heading">
            <h1>Marcas</h1>
            <button class="profile-save" type="button" wire:click="registrar">＋ Registrar marca</button>
        </div>

        @if ($bloqueo)
            <p class="panel-alert" role="alert">{{ $bloqueo }}</p>
        @endif

        <div class="users-table-card" wire:loading.delay.class="esta-cargando" wire:loading.delay.attr="aria-busy" wire:target="gotoPage,previousPage,nextPage">
            <div class="users-table-scroll">
                <table class="users-table">
                    <caption class="sr-only">Lista de marcas</caption>
                    <thead>
                        <tr>
                            @foreach (['N°', 'Logo', 'Nombre', 'Productos', 'Acciones'] as $columna)
                                <th scope="col">{{ $columna }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($marcas as $marca)
                            <tr wire:key="marca-{{ $marca->id }}">
                                <td>{{ str_pad($marcas->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    @if ($marca->logo_url)
                                        <img class="brand-thumb" src="{{ $marca->logo_url }}" alt="Logo de {{ $marca->nombre }}" loading="lazy">
                                    @else
                                        <span class="brand-thumb-empty">Sin logo</span>
                                    @endif
                                </td>
                                <td>{{ $marca->nombre }}</td>
                                <td>{{ $marca->productos_count }}</td>
                                <td class="user-actions">
                                    <button type="button" class="user-action user-action-edit" wire:click="editar({{ $marca->id }})" title="Editar" aria-label="Editar {{ $marca->nombre }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l5-1L21 7a2.8 2.8 0 0 0-4-4L5 15Z"/></svg>
                                    </button>
                                    <button type="button" class="user-action user-action-delete" wire:click="confirmarEliminacion({{ $marca->id }})" title="Eliminar" aria-label="Eliminar {{ $marca->nombre }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-admin.paginacion :paginador="$marcas" nombre="marcas" />
        </div>

        @if ($aviso)
            <p id="users-status" role="status">{{ $aviso }}</p>
        @endif
    </main>

    @if ($formularioAbierto)
        <dialog class="user-dialog" wire:key="formulario-marca" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="brand-dialog-title">
            <button type="button" class="user-dialog-close" wire:click="cerrar" aria-label="Cerrar registro">×</button>
            <div class="user-dialog-heading">
                <h2 id="brand-dialog-title">{{ $marcaId ? 'Editar marca' : 'Registrar marca' }}</h2>
            </div>
            <form wire:submit="guardar" novalidate>
                <div class="user-form-fields">
                    <label class="user-form-wide">Nombre
                        <input wire:model="nombre" name="nombre" type="text" maxlength="100" autocomplete="off">
                        @error('nombre') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide">Logo (JPG, PNG o WEBP, máximo 5 MB)
                        <input wire:model="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp">
                        @error('logo') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                </div>

                <p wire:loading wire:target="logo" role="status">Subiendo logo…</p>

                @if ($logo && ! $errors->has('logo') && $logo->isPreviewable())
                    <img class="brand-preview" src="{{ $logo->temporaryUrl() }}" alt="Vista previa del logo nuevo">
                @elseif ($enEdicion?->logo_url)
                    <img class="brand-preview" src="{{ $enEdicion->logo_url }}" alt="Logo actual">
                @endif

                <div class="user-dialog-actions">
                    <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                    <button class="profile-save" type="submit" wire:loading.attr="disabled" wire:target="guardar,logo">Guardar marca</button>
                </div>
            </form>
        </dialog>
    @endif

    @if ($aEliminar)
        <dialog class="user-dialog user-delete-dialog" wire:key="eliminar-marca" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="delete-brand-title">
            <h2 id="delete-brand-title">Eliminar marca</h2>
            <p>¿Eliminar la marca {{ $aEliminar->nombre }}?</p>
            <div class="user-dialog-actions">
                <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                <button type="button" class="user-delete-confirm" wire:click="eliminar" wire:loading.attr="disabled" wire:target="eliminar">Eliminar marca</button>
            </div>
        </dialog>
    @endif
</div>
