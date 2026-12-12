<div class="users-wrapper">
    <main class="users-main">
        <p class="profile-breadcrumb"><a href="{{ route('admin.inicio') }}">Inicio</a> / Carrusel</p>

        <div class="users-heading">
            <h1>Carrusel del inicio</h1>
        </div>
        <p class="profile-subtitle">Las imágenes rotan de fondo en la portada del sitio, en este orden. Se recomiendan fotos horizontales de al menos 1920 × 1080 px; el texto de la portada va a la izquierda.</p>

        <form class="carrusel-subir" wire:submit="subir" novalidate>
            <label>Agregar imagen (JPG, PNG o WEBP, máximo 8 MB)
                <input wire:model="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp">
                @error('imagen') <span class="user-field-hint">{{ $message }}</span> @enderror
            </label>
            <p wire:loading wire:target="imagen" role="status">Subiendo imagen…</p>
            @if ($imagen && ! $errors->has('imagen') && $imagen->isPreviewable())
                <img class="carrusel-vista-previa" src="{{ $imagen->temporaryUrl() }}" alt="Vista previa de la imagen nueva">
            @endif
            <button class="profile-save" type="submit" wire:loading.attr="disabled" wire:target="subir,imagen">Agregar al carrusel</button>
        </form>

        @if ($imagenes->isEmpty())
            <p class="carrusel-vacio">Todavía no hay imágenes: la portada muestra la foto del almacén.</p>
        @else
            <ol class="carrusel-lista">
                @foreach ($imagenes as $item)
                    <li wire:key="carrusel-{{ $item->id }}">
                        <img src="{{ $item->url }}" alt="Imagen {{ $loop->iteration }} del carrusel" loading="lazy">
                        <div class="carrusel-acciones">
                            <span class="carrusel-numero">{{ $loop->iteration }}</span>
                            <button type="button" class="user-action" wire:click="mover({{ $item->id }}, -1)" @disabled($loop->first) title="Mover antes" aria-label="Mover la imagen {{ $loop->iteration }} antes">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>
                            </button>
                            <button type="button" class="user-action" wire:click="mover({{ $item->id }}, 1)" @disabled($loop->last) title="Mover después" aria-label="Mover la imagen {{ $loop->iteration }} después">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                            </button>
                            <button type="button" class="user-action user-action-delete" wire:click="confirmarEliminacion({{ $item->id }})" title="Eliminar" aria-label="Eliminar la imagen {{ $loop->iteration }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg>
                            </button>
                        </div>
                    </li>
                @endforeach
            </ol>
        @endif

        @if ($aviso)
            <p id="users-status" role="status">{{ $aviso }}</p>
        @endif
    </main>

    @if ($aEliminar)
        <dialog class="user-dialog user-delete-dialog" wire:key="eliminar-carrusel" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="delete-slide-title">
            <h2 id="delete-slide-title">Eliminar imagen</h2>
            <img class="carrusel-vista-previa" src="{{ $aEliminar->url }}" alt="Imagen a eliminar">
            <p>¿Quitar esta imagen del carrusel?</p>
            <div class="user-dialog-actions">
                <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                <button type="button" class="user-delete-confirm" wire:click="eliminar" wire:loading.attr="disabled" wire:target="eliminar">Eliminar imagen</button>
            </div>
        </dialog>
    @endif
</div>
