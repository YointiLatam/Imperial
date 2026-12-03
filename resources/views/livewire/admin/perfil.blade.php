@php
    $soloLectura = ! $usuario->isAdministrador();
@endphp

<div class="users-wrapper">
    <main class="profile-main">
        <p class="profile-breadcrumb"><a href="{{ route('admin.inicio') }}">Inicio</a> / Mi perfil</p>
        <h1>Mi perfil</h1>

        <div class="profile-layout">
            <aside class="profile-identity">
                <div class="profile-initials" aria-hidden="true">{{ mb_strtoupper(mb_substr($usuario->nombres, 0, 1).mb_substr($usuario->apellidos, 0, 1)) }}</div>
                <h2>{{ $usuario->nombre_completo }}</h2>
                <span class="profile-role">{{ $usuario->role->label() }}</span>
                <div class="profile-identity-caption">
                    <strong>Cuenta de Imperial</strong>
                    <p>Tu espacio de trabajo</p>
                </div>
            </aside>

            <form class="profile-form" wire:submit="guardar" novalidate>
                <h2>Información personal</h2>
                <div class="profile-fields" x-data="{ visible: false }">
                    <label class="profile-validated-field">Nombres
                        <input wire:model="nombres" name="nombres" type="text" maxlength="100" autocomplete="given-name" @readonly($soloLectura)>
                        @error('nombres') <span class="profile-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="profile-validated-field">Apellidos
                        <input wire:model="apellidos" name="apellidos" type="text" maxlength="100" autocomplete="family-name" @readonly($soloLectura)>
                        @error('apellidos') <span class="profile-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="profile-validated-field">DNI
                        <input wire:model="dni" name="dni" type="text" maxlength="8" inputmode="numeric" autocomplete="off" @readonly($soloLectura)>
                        @error('dni') <span class="profile-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="profile-validated-field">Teléfono
                        <input wire:model="telefono" name="telefono" type="tel" maxlength="20" autocomplete="tel">
                        @error('telefono') <span class="profile-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="profile-validated-field profile-full">Correo electrónico
                        <input wire:model="email" name="email" type="email" maxlength="255" autocomplete="email">
                        @error('email') <span class="profile-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="profile-validated-field">Contraseña actual
                        <input wire:model="password_actual" name="password_actual" type="password" x-bind:type="visible ? 'text' : 'password'" autocomplete="current-password" placeholder="Solo para cambiarla">
                        @error('password_actual') <span class="profile-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="profile-validated-field">Nueva contraseña
                        <div class="profile-password-input">
                            <input wire:model="password" name="password" type="password" x-bind:type="visible ? 'text' : 'password'" autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                            <button type="button" x-on:click="visible = ! visible" x-bind:aria-pressed="visible" aria-label="Mostrar u ocultar contraseñas">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password') <span class="profile-field-hint">{{ $message }}</span> @enderror
                    </label>
                    <label class="profile-validated-field">Confirmar nueva contraseña
                        <input wire:model="password_confirmation" name="password_confirmation" type="password" x-bind:type="visible ? 'text' : 'password'" autocomplete="new-password">
                    </label>
                    <label class="profile-validated-field">Tipo de usuario
                        <input value="{{ $usuario->role->label() }}" readonly aria-readonly="true">
                    </label>
                </div>
                <div class="profile-actions">
                    <button class="profile-secondary" type="button" wire:click="cancelar">Cancelar</button>
                    <button class="profile-save" type="submit" wire:loading.attr="disabled" wire:target="guardar">Guardar cambios</button>
                </div>
                @if ($guardado)
                    <p id="profile-status" role="status">Cambios guardados.</p>
                @endif
            </form>
        </div>
    </main>
</div>
