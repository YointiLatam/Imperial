<div class="users-wrapper">
    <main class="users-main">
        <p class="profile-breadcrumb"><a href="{{ route('admin.inicio') }}">Inicio</a> / Usuarios</p>

        <div class="users-heading">
            <h1>Usuarios</h1>
            <button class="profile-save" type="button" wire:click="registrar">＋ Registrar usuario</button>
        </div>

        <div class="users-table-card">
            <div class="users-table-scroll">
                <table class="users-table">
                    <caption class="sr-only">Lista de usuarios</caption>
                    <thead>
                        <tr>
                            @foreach (['N°', 'Fecha de registro', 'Nombres', 'Apellidos', 'DNI', 'Correo', 'Teléfono', 'Acciones'] as $columna)
                                <th scope="col">{{ $columna }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr wire:key="usuario-{{ $usuario->id }}">
                                <td>{{ str_pad($usuarios->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $usuario->created_at->timezone('America/Lima')->format('d/m/Y') }}</td>
                                <td>{{ $usuario->nombres }}</td>
                                <td>{{ $usuario->apellidos }}</td>
                                <td>{{ $usuario->dni }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td>{{ $usuario->telefono }}</td>
                                <td class="user-actions">
                                    <button type="button" class="user-action user-action-edit" wire:click="editar({{ $usuario->id }})" title="Editar" aria-label="Editar a {{ $usuario->nombre_completo }}">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 5 4 4M4 20l5-1L21 7a2.8 2.8 0 0 0-4-4L5 15Z"/></svg>
                                    </button>
                                    @can('delete', $usuario)
                                        <button type="button" class="user-action user-action-delete" wire:click="confirmarEliminacion({{ $usuario->id }})" title="Eliminar" aria-label="Eliminar a {{ $usuario->nombre_completo }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7"/></svg>
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="users-table-footer">
                <p id="users-count" role="status">Mostrando {{ $usuarios->firstItem() }}–{{ $usuarios->lastItem() }} de {{ $usuarios->total() }} usuarios</p>
                <nav id="users-pagination" aria-label="Páginas de usuarios">
                    <button type="button" wire:click="previousPage" aria-label="Página anterior" @disabled($usuarios->onFirstPage())>‹</button>
                    @for ($pagina = 1; $pagina <= $usuarios->lastPage(); $pagina++)
                        <button type="button" wire:click="gotoPage({{ $pagina }})" aria-label="Página {{ $pagina }}" @if ($pagina === $usuarios->currentPage()) aria-current="page" @endif>{{ $pagina }}</button>
                    @endfor
                    <button type="button" wire:click="nextPage" aria-label="Página siguiente" @disabled(! $usuarios->hasMorePages())>›</button>
                </nav>
            </div>
        </div>

        @if ($aviso)
            <p id="users-status" role="status">{{ $aviso }}</p>
        @endif
    </main>

    @if ($formularioAbierto)
        {{-- wire:ignore.self conserva el atributo "open" que añade showModal(). --}}
        <dialog class="user-dialog" wire:key="formulario-usuario" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="user-dialog-title">
            <button type="button" class="user-dialog-close" wire:click="cerrar" aria-label="Cerrar registro">×</button>
            <div class="user-dialog-heading">
                <h2 id="user-dialog-title">{{ $usuarioId ? 'Editar usuario' : 'Registrar usuario' }}</h2>
            </div>
            <form wire:submit="guardar" novalidate>
                <div class="user-form-fields">
                    <label>Nombres
                        <input wire:model="nombres" name="nombres" type="text" maxlength="100" autocomplete="off">
                        @error('nombres') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>Apellidos
                        <input wire:model="apellidos" name="apellidos" type="text" maxlength="100" autocomplete="off">
                        @error('apellidos') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>DNI
                        <input wire:model="dni" name="dni" type="text" maxlength="8" inputmode="numeric" autocomplete="off">
                        @error('dni') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label>Teléfono
                        <input wire:model="telefono" name="telefono" type="tel" maxlength="20" autocomplete="off">
                        @error('telefono') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide">Correo electrónico
                        <input wire:model="email" name="email" type="email" maxlength="255" autocomplete="off">
                        @error('email') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide" x-data="{ visible: false }">Contraseña
                        <div class="profile-password-input">
                            <input wire:model="password" name="password" type="password" x-bind:type="visible ? 'text' : 'password'" autocomplete="new-password" placeholder="{{ $usuarioId ? 'Dejar vacía para conservarla' : 'Mínimo 8 caracteres' }}">
                            <button type="button" x-on:click="visible = ! visible" x-bind:aria-pressed="visible" aria-label="Mostrar u ocultar contraseña">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="user-form-wide">Tipo de usuario
                        <select wire:model="role" name="role" @disabled($usuarioId === auth()->id())>
                            <option value="">Seleccionar tipo</option>
                            @foreach ($roles as $opcion)
                                <option value="{{ $opcion->value }}">{{ $opcion->label() }}</option>
                            @endforeach
                        </select>
                        @error('role') <span class="user-field-hint">{{ $message }}</span> @enderror
                    </label>
                </div>
                <div class="user-dialog-actions">
                    <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                    <button class="profile-save" type="submit" wire:loading.attr="disabled" wire:target="guardar">Guardar usuario</button>
                </div>
            </form>
        </dialog>
    @endif

    @if ($aEliminar)
        <dialog class="user-dialog user-delete-dialog" wire:key="eliminar-usuario" wire:ignore.self x-data x-init="$el.showModal()" x-on:cancel.prevent="$wire.cerrar()" aria-labelledby="delete-user-title">
            <h2 id="delete-user-title">Eliminar usuario</h2>
            <p>¿Eliminar a {{ $aEliminar->nombre_completo }}? Ya no podrá ingresar al panel.</p>
            <div class="user-dialog-actions">
                <button type="button" class="profile-secondary" wire:click="cerrar">Cancelar</button>
                <button type="button" class="user-delete-confirm" wire:click="eliminar" wire:loading.attr="disabled" wire:target="eliminar">Eliminar usuario</button>
            </div>
        </dialog>
    @endif
</div>
