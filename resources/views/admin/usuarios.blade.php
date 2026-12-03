@extends('layouts.admin')

@section('titulo', 'Usuarios')

@push('scripts')
    @vite(['resources/js/users.js'])
@endpush

@section('contenido')
<main class="users-main">
<p class="profile-breadcrumb">
<a href="/admin">Inicio</a> / Usuarios</p>
<div class="users-heading">
<div>
<h1>Usuarios</h1>
</div>
<button class="profile-save" id="register-user" type="button">＋ Registrar usuario</button>
</div>
<div class="users-table-card">
<div class="users-table-scroll">
<table class="users-table">
<caption class="sr-only">Lista de usuarios</caption>
<thead>
<tr>
<th scope="col">N°</th>
<th scope="col">Fecha de registro</th>
<th scope="col">Nombres</th>
<th scope="col">Apellidos</th>
<th scope="col">DNI</th>
<th scope="col">Correo</th>
<th scope="col">Teléfono</th>
<th scope="col">Acciones</th>
</tr>
</thead>
<tbody id="users-body">
</tbody>
</table>
</div>
<div class="users-table-footer">
<p id="users-count" role="status">
</p>
<nav id="users-pagination" aria-label="Páginas de usuarios">
</nav>
</div>
</div>
<p id="users-status" role="status" hidden>
</p>
</main>
<dialog class="user-dialog" id="user-dialog" aria-labelledby="user-dialog-title">
<button type="button" class="user-dialog-close" aria-label="Cerrar registro">×</button>
<div class="user-dialog-heading">
<span>
</span>
<h2 id="user-dialog-title">Registrar usuario</h2>
</div>
<form id="user-form">
<div class="user-form-fields">
<label>Nombres<input name="names" type="text" required maxlength="80" autocomplete="given-name">
</label>
<label>Apellidos<input name="surnames" type="text" required maxlength="100" autocomplete="family-name">
</label>
<label>DNI<input name="dni" type="text" required pattern="[0-9]{8}" maxlength="8" inputmode="numeric">
</label>
<label>Teléfono<input name="phone" type="tel" required maxlength="20" autocomplete="tel">
</label>
<label class="user-form-wide">Correo electrónico<input name="email" type="email" required maxlength="150" autocomplete="email">
</label>
<label class="user-form-wide">Contraseña<div class="profile-password-input">
<input name="password" type="password" required minlength="8" autocomplete="new-password">
<button type="button" id="user-password-toggle" aria-label="Mostrar contraseña" aria-pressed="false">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
<circle cx="12" cy="12" r="3"/>
</svg>
</button>
</div>
</label>
<label class="user-form-wide">Tipo de usuario<select name="role" required>
<option value="">Seleccionar tipo</option>
<option>Superadministrador</option>
<option>Trabajador</option>

</select>
</label>
</div>
<p id="user-form-error" role="alert" hidden>
</p>
<div class="user-dialog-actions">
<button type="button" class="profile-secondary user-cancel">Cancelar</button>
<button class="profile-save" type="submit">Guardar usuario</button>
</div>
</form>
</dialog>
<dialog class="user-dialog user-delete-dialog" id="delete-user-dialog" aria-labelledby="delete-user-title">
<h2 id="delete-user-title">Eliminar usuario</h2>
<p id="delete-user-message">
</p>
<div class="user-dialog-actions">
<button class="profile-secondary" id="delete-user-cancel" type="button">Cancelar</button>
<button class="user-delete-confirm" id="delete-user-confirm" type="button">Eliminar usuario</button>
</div>
</dialog>
@endsection
