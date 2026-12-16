<div class="users-wrapper"
     x-data="{
        enlace: '',
        async copiar(url) {
            try {
                await navigator.clipboard.writeText(url);
                this.enlace = 'Enlace copiado';
            } catch {
                this.enlace = 'No se pudo copiar. Enlace: ' + url;
            }
        },
     }">
    <main class="users-main">
        <p class="profile-breadcrumb"><a href="{{ route('admin.inicio') }}">Inicio</a> / Productos</p>

        <div class="users-heading">
            <h1>Productos</h1>
            <button class="profile-save" type="button" wire:click="registrar">＋ Registrar producto</button>
        </div>

        <x-admin.pestanas-papelera :papelera="$enPapelera" :eliminados="$totalEliminados" nombre="productos" />

        <div class="products-filters" role="search" aria-label="Filtrar productos">
            <label class="products-search">Buscar
                <input wire:model.live.debounce.300ms="buscar" name="buscar" type="search" placeholder="Nombre, código, OEM o aplicación" autocomplete="off">
            </label>
            <label>Sistema
                <select wire:model.live="sistema" name="sistema">
                    <option value="">Todos</option>
                    @foreach ($sistemas as $opcion)
                        <option value="{{ $opcion->id }}">{{ $opcion->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label>Marca
                <select wire:model.live="marca" name="marca">
                    <option value="">Todas</option>
                    @foreach ($marcas as $opcion)
                        <option value="{{ $opcion->id }}">{{ $opcion->nombre }}</option>
                    @endforeach
                </select>
            </label>
            <label>Stock
                <select wire:model.live="existencias" name="existencias">
                    <option value="">Todos</option>
                    <option value="con">Con stock</option>
                    <option value="sin">Sin stock</option>
                </select>
            </label>
            <label>Foto
                <select wire:model.live="foto" name="foto">
                    <option value="">Todas</option>
                    <option value="con">Con foto</option>
                    <option value="sin">Sin foto</option>
                </select>
            </label>
            @if ($hayFiltros)
                <button type="button" class="profile-secondary" wire:click="limpiarFiltros">Limpiar filtros</button>
            @endif
        </div>

        <div class="users-table-card" wire:loading.delay.class="esta-cargando" wire:loading.delay.attr="aria-busy" wire:target="buscar,sistema,marca,existencias,foto,mostrar,gotoPage,previousPage,nextPage">
            <div class="users-table-scroll">
                <table class="users-table products-table">
                    <caption class="sr-only">Lista de productos</caption>
                    <thead>
                        <tr>
                            @foreach (['N°', $enPapelera ? 'Eliminado' : 'Fecha', 'Nombre', 'Marca', 'Código', 'OEM', 'Sistema', 'Stock', 'Precio', 'Descripción', 'Aplicación', 'Imagen', 'Acciones'] as $columna)
                                <th scope="col">{{ $columna }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($productos as $producto)
                            <tr wire:key="producto-{{ $producto->id }}">
                                <td>{{ str_pad($productos->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ ($enPapelera ? $producto->deleted_at : $producto->created_at)->format('d/m/Y') }}</td>
                                <td>{{ $producto->nombre }}</td>
                                <td>{{ $producto->marca->nombre }}</td>
                                <td>{{ $producto->codigo }}</td>
                                <td>{{ $producto->oem ?? '—' }}</td>
                                <td>{{ $producto->sistema->nombre }}</td>
                                <td>{{ $producto->stock }}</td>
                                <td>{{ $producto->precio === null ? '—' : 'US$ '.number_format((float) $producto->precio, 2) }}</td>
                                <td title="{{ $producto->descripcion }}">{{ $producto->descripcion ?? '—' }}</td>
                                <td title="{{ $producto->aplicacion }}">{{ $producto->aplicacion ?? '—' }}</td>
                                <td>
                                    @if ($producto->imagen_url)
                                        <img src="{{ $producto->imagen_url }}" alt="Imagen de {{ $producto->nombre }}" loading="lazy">
                                    @else
                                        <span class="brand-thumb-empty">Sin imagen</span>
                                    @endif
                                </td>
                                <td class="user-actions">
                                    @if ($enPapelera)
                                        <button type="button" class="user-action user-action-edit" wire:click="restaurar({{ $producto->id }})" title="Restaurar" aria-label="Restaurar {{ $producto->nombre }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7L3 8M3 3v5h5"/></svg>
                                        </button>
                                        <button type="button" class="user-action user-action-delete" wire:click="confirmarEliminacionDefinitiva({{ $producto->id }})" title="Eliminar definitivamente" aria-label="Eliminar definitivamente {{ $producto->nombre }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg>
                                        </button>
                                    @else
                                        <button type="button" class="user-action" wire:click="ver({{ $producto->id }})" title="Ver" aria-label="Ver {{ $producto->nombre }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                                        </button>
                                        <button type="button" class="user-action" data-enlace="{{ route('catalogo.producto', $producto->slug) }}" x-on:click="copiar($el.dataset.enlace)" title="Compartir" aria-label="Compartir {{ $producto->nombre }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 3h7v7M21 3 10 14M10 5H4v16h16v-6"/></svg>
                                        </button>
                                        <button type="button" class="user-action user-action-edit" wire:click="editar({{ $producto->id }})" title="Editar" aria-label="Editar {{ $producto->nombre }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l5-1L21 7a2.8 2.8 0 0 0-4-4L5 15Z"/></svg>
                                        </button>
                                        <button type="button" class="user-action user-action-delete" wire:click="confirmarEliminacion({{ $producto->id }})" title="Eliminar" aria-label="Eliminar {{ $producto->nombre }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="13">{{ match (true) {
                                $hayFiltros => 'Ningún producto coincide con la búsqueda.',
                                $enPapelera => 'La papelera está vacía.',
                                default => 'Todavía no hay productos registrados.',
                            } }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-admin.paginacion :paginador="$productos" :nombre="$enPapelera ? 'productos eliminados' : 'productos'" :vacio="match (true) {
                $hayFiltros => 'Sin resultados',
                $enPapelera => 'No hay productos eliminados',
                default => null,
            }" />
        </div>

        @if ($aviso)
            <p id="users-status" role="status">{{ $aviso }}</p>
        @endif

        <p class="share-notice" role="status" x-show="enlace" x-text="enlace" x-cloak
           x-effect="if (enlace === 'Enlace copiado') setTimeout(() => enlace = '', 3000)"></p>
    </main>

    @if ($formularioAbierto)
        <dialog class="user-dialog product-dialog-admin" wire:key="formulario-producto" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="product-dialog-title">
            <button type="button" class="user-dialog-close" wire:click="cerrar" aria-label="Cerrar producto">×</button>
            <div class="user-dialog-heading">
                <h2 id="product-dialog-title">{{ $productoId ? 'Editar producto' : 'Registrar producto' }}</h2>
            </div>
            <form wire:submit="guardar" novalidate>
                <div class="user-form-fields">
                    <label class="user-form-wide">Nombre
                        <input wire:model="nombre" name="nombre" type="text" maxlength="150" autocomplete="off">
                        @error('nombre') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>Marca
                        <span class="product-brand-input">
                            <select wire:model="marca_id" name="marca_id">
                                <option value="">Seleccionar marca</option>
                                @foreach ($marcas as $marca)
                                    <option value="{{ $marca->id }}" wire:key="opcion-marca-{{ $marca->id }}">{{ $marca->nombre }}</option>
                                @endforeach
                            </select>
                            <button type="button" wire:click="registrarMarca" aria-label="Registrar marca" title="Registrar marca">＋</button>
                        </span>
                        @error('marca_id') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>Sistema
                        <select wire:model="sistema_id" name="sistema_id">
                            <option value="">Seleccionar sistema</option>
                            @foreach ($sistemas as $sistema)
                                <option value="{{ $sistema->id }}">{{ $sistema->nombre }}</option>
                            @endforeach
                        </select>
                        @error('sistema_id') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>Código
                        <input wire:model="codigo" name="codigo" type="text" maxlength="50" autocomplete="off">
                        @error('codigo') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>OEM (opcional)
                        <input wire:model="oem" name="oem" type="text" maxlength="50" autocomplete="off">
                        @error('oem') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>Precio en US$ (opcional)
                        <input wire:model="precio" name="precio" type="number" min="0" step="0.01" inputmode="decimal">
                        @error('precio') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>Stock
                        <input wire:model="stock" name="stock" type="number" min="0" step="1" inputmode="numeric">
                        @error('stock') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide">Descripción (opcional)
                        <textarea wire:model="descripcion" name="descripcion" rows="2" maxlength="1000"></textarea>
                        @error('descripcion') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide">Aplicación (opcional)
                        <input wire:model="aplicacion" name="aplicacion" type="text" maxlength="255" autocomplete="off">
                        @error('aplicacion') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide product-upload">Imagen (JPG, PNG o WEBP, máximo 5 MB)
                        <input wire:model="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp">
                        @error('imagen') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                </div>

                <p wire:loading wire:target="imagen" role="status">Subiendo imagen…</p>

                @if ($imagen && ! $errors->has('imagen'))
                    <div class="upload-preview">
                        @if ($imagen->isPreviewable())
                            <img src="{{ $imagen->temporaryUrl() }}" alt="Vista previa de la imagen nueva">
                        @endif
                        <span>{{ $imagen->getClientOriginalName() }}</span>
                        <button type="button" wire:click="quitarImagen" aria-label="Quitar imagen">×</button>
                    </div>
                @elseif ($enEdicion?->imagen_url)
                    <img class="brand-preview" src="{{ $enEdicion->imagen_url }}" alt="Imagen actual">
                @endif

                <div class="user-dialog-actions">
                    <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                    <button class="profile-save" type="submit" wire:loading.attr="disabled" wire:target="guardar,imagen">Guardar producto</button>
                </div>
            </form>
        </dialog>
    @endif

    @if ($marcaAbierta)
        <dialog class="user-dialog" wire:key="marca-rapida" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrarMarca()" aria-labelledby="quick-brand-title">
            <button type="button" class="user-dialog-close" wire:click="cerrarMarca" aria-label="Cerrar marca">×</button>
            <div class="user-dialog-heading">
                <h2 id="quick-brand-title">Registrar marca</h2>
            </div>
            <form wire:submit="guardarMarca" novalidate>
                <div class="user-form-fields">
                    <label class="user-form-wide">Nombre de marca
                        <input wire:model="marcaNombre" name="marcaNombre" type="text" maxlength="100" autocomplete="off">
                        @error('marcaNombre') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide">Logo (JPG, PNG o WEBP, máximo 5 MB)
                        <input wire:model="marcaLogo" name="marcaLogo" type="file" accept="image/jpeg,image/png,image/webp">
                        @error('marcaLogo') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                </div>

                <p wire:loading wire:target="marcaLogo" role="status">Subiendo logo…</p>

                @if ($marcaLogo && ! $errors->has('marcaLogo') && $marcaLogo->isPreviewable())
                    <img class="brand-preview" src="{{ $marcaLogo->temporaryUrl() }}" alt="Vista previa del logo">
                @endif

                <div class="user-dialog-actions">
                    <button type="button" class="profile-secondary" wire:click="cerrarMarca">Cancelar</button>
                    <button class="profile-save" type="submit" wire:loading.attr="disabled" wire:target="guardarMarca,marcaLogo">Guardar marca</button>
                </div>
            </form>
        </dialog>
    @endif

    @if ($enVista)
        <dialog class="user-dialog product-preview-dialog" wire:key="ver-producto-{{ $enVista->id }}" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="preview-product-title">
            <button type="button" class="user-dialog-close" wire:click="cerrar" aria-label="Cerrar detalle">×</button>
            <div class="user-dialog-heading">
                <h2 id="preview-product-title">{{ $enVista->nombre }}</h2>
            </div>
            <x-producto-ficha :producto="$enVista->paraVista()" />
        </dialog>
    @endif

    @if ($aEliminar)
        <dialog class="user-dialog user-delete-dialog" wire:key="eliminar-producto" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="delete-product-title">
            <h2 id="delete-product-title">Eliminar producto</h2>
            <p>¿Eliminar el producto {{ $aEliminar->nombre }} (código {{ $aEliminar->codigo }})?</p>
            <div class="user-dialog-actions">
                <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                <button type="button" class="user-delete-confirm" wire:click="eliminar" wire:loading.attr="disabled" wire:target="eliminar">Eliminar producto</button>
            </div>
        </dialog>
    @endif

    @if ($aEliminarDefinitivo)
        <dialog class="user-dialog user-delete-dialog" wire:key="eliminar-definitivo-producto" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="force-delete-product-title">
            <h2 id="force-delete-product-title">Eliminar definitivamente</h2>
            <p>¿Eliminar para siempre el producto {{ $aEliminarDefinitivo->nombre }} (código {{ $aEliminarDefinitivo->codigo }}) y su imagen? No se puede deshacer.</p>
            <div class="user-dialog-actions">
                <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                <button type="button" class="user-delete-confirm" wire:click="eliminarDefinitivamente" wire:loading.attr="disabled" wire:target="eliminarDefinitivamente">Eliminar definitivamente</button>
            </div>
        </dialog>
    @endif
</div>
