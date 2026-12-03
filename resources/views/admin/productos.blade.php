@extends('layouts.admin')

@section('titulo', 'Productos')

@push('scripts')
    @vite(['resources/js/products.js'])
@endpush

@section('contenido')
<main class="users-main">
<p class="profile-breadcrumb">
<a href="/admin">Inicio</a> / Productos</p>
<div class="users-heading">
<div>
<h1>Productos</h1>
</div>
<button type="button" class="profile-save" id="register-product">＋ Registrar producto</button>
</div>
<div class="users-table-card">
<div class="users-table-scroll">
<table class="users-table products-table">
<caption class="sr-only">Lista de productos</caption>
<thead>
<tr>
<th scope="col">N°</th>
<th scope="col">Fecha</th>
<th scope="col">Nombre</th>
<th scope="col">Marca</th>
<th scope="col">Código</th>
<th scope="col">OEM</th>
<th scope="col">Sistema</th>
<th scope="col">Stock</th>
<th scope="col">Precio</th>
<th scope="col">Descripción</th>
<th scope="col">Aplicación</th>
<th scope="col">Imagen</th>
<th scope="col">Acciones</th>
</tr>
</thead>
<tbody id="products-body">
</tbody>
</table>
</div>
<div class="users-table-footer">
<p id="products-count" role="status">
</p>
<nav id="products-pagination" aria-label="Páginas de productos">
</nav>
</div>
</div>
<p id="products-status" role="status" hidden>
</p>
</main>
<dialog class="user-dialog product-dialog-admin" id="product-editor" aria-labelledby="product-editor-title">
<button type="button" class="user-dialog-close" data-close="product-editor" aria-label="Cerrar producto">×</button>
<div class="user-dialog-heading">
<span>
</span>
<h2 id="product-editor-title">Registrar producto</h2>
</div>
<form id="product-form">
<div class="user-form-fields">
<label class="user-form-wide">Nombre<input name="name" required minlength="3" maxlength="120">
</label>
<label>Marca<div class="product-brand-input">
<select name="brand" required>
</select>
<button type="button" id="add-brand" aria-label="Registrar marca">＋</button>
</div>
</label>
<label>Sistema<select name="system" required>
<option>Frenos</option>
<option>Suspensión y dirección</option>
<option>Refrigeración</option>
<option>Transmisión</option>
<option>Embrague</option>
<option>Filtración</option>
<option>Cubos y ruedas</option>
</select>
</label>
<label>Código<input name="code" type="text" required maxlength="40">
</label>
<label>Precio<input name="price" type="number" min="0" step="0.01">
</label>
<label>OEM<input name="oem" type="text" maxlength="60">
</label>
<label>Stock<input name="stock" type="number" required min="0" step="1">
</label>
<label class="user-form-wide">Descripción<textarea name="description" rows="2" maxlength="1000">
</textarea>
</label>
<label class="user-form-wide">Aplicación<input name="application" maxlength="150">
</label>
<div class="user-form-wide product-upload">
<label>Imagen<input type="file" id="product-image" accept="image/jpeg,image/png,image/webp">
</label>
<div class="upload-preview" id="product-image-preview" hidden>
<img alt="Vista previa del producto">
<span>
</span>
<button type="button" id="remove-product-image" aria-label="Quitar imagen">×</button>
</div>
</div>
</div>
<p id="product-error" role="alert" hidden>
</p>
<div class="user-dialog-actions">
<button type="button" class="profile-secondary" data-close="product-editor">Cancelar</button>
<button class="profile-save">Guardar producto</button>
</div>
</form>
</dialog>
<dialog class="user-dialog" id="brand-editor" aria-labelledby="brand-title">
<button type="button" class="user-dialog-close" data-close="brand-editor" aria-label="Cerrar marca">×</button>
<div class="user-dialog-heading">
<span>
</span>
<h2 id="brand-title">Registrar marca</h2>
</div>
<form id="brand-form">
<div class="user-form-fields">
<label class="user-form-wide">Nombre de marca<input name="name" required minlength="2" maxlength="60">
</label>
<label class="user-form-wide">Logotipo<input type="file" id="brand-image" accept="image/jpeg,image/png,image/webp" required>
</label>
<div class="upload-preview user-form-wide" id="brand-image-preview" hidden>
<img alt="Vista previa del logotipo">
<span>
</span>
<button type="button" id="remove-brand-image" aria-label="Quitar logotipo">×</button>
</div>
</div>
<p id="brand-error" role="alert" hidden>
</p>
<div class="user-dialog-actions">
<button type="button" class="profile-secondary" data-close="brand-editor">Cancelar</button>
<button class="profile-save">Guardar marca</button>
</div>
</form>
</dialog>
<dialog class="user-dialog" id="product-viewer" aria-labelledby="product-view-title">
<button class="user-dialog-close" type="button" data-close="product-viewer" aria-label="Cerrar detalle">×</button>
<div id="product-view-content">
</div>
</dialog>
<dialog class="user-dialog user-delete-dialog" id="product-delete" aria-labelledby="product-delete-title">
<h2 id="product-delete-title">Eliminar producto</h2>
<p id="product-delete-message">
</p>
<div class="user-dialog-actions">
<button type="button" class="profile-secondary" data-close="product-delete">Cancelar</button>
<button type="button" class="user-delete-confirm" id="confirm-product-delete">Eliminar producto</button>
</div>
</dialog>
<dialog class="user-dialog" id="product-share" aria-labelledby="product-share-title">
<button class="user-dialog-close" type="button" data-close="product-share" aria-label="Cerrar compartir">×</button>
<h2 id="product-share-title">Compartir producto</h2>
<textarea id="product-share-text" readonly rows="2" aria-label="Enlace para compartir">
</textarea>
<div class="user-dialog-actions">
<div class="product-share-icons" aria-label="Compartir en redes sociales">
<button type="button" id="copy-product" class="share-network" aria-label="Copiar enlace" title="Copiar enlace">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
<rect x="8" y="8" width="13" height="13" rx="2"/>
<path d="M16 8V3H3v13h5"/>
</svg>
</button>
<a id="product-whatsapp" class="share-network" target="_blank" rel="noopener" aria-label="Compartir en Whatsapp" title="Whatsapp">
<img src="/images/brands/whatsapp.svg" width="25" height="25" alt="">
</a>
<a id="product-facebook" class="share-network" target="_blank" rel="noopener" aria-label="Compartir en Facebook" title="Facebook">
<img src="/images/brands/facebook.svg" width="25" height="25" alt="">
</a>
<a id="product-telegram" class="share-network" target="_blank" rel="noopener" aria-label="Compartir en Telegram" title="Telegram">
<img src="/images/brands/telegram.svg" width="25" height="25" alt="">
</a>
<a id="product-x" class="share-network" target="_blank" rel="noopener" aria-label="Compartir en X" title="X">
<img src="/images/brands/x.svg" width="25" height="25" alt="">
</a>
</div>
</div>
<p id="copy-status" role="status">
</p>
</dialog>
@endsection
