{{-- Hoja de reclamación ya registrada: constancia pública y detalle del panel. --}}
@props(['reclamacion'])

@inject('settings', \App\Support\SiteSettings::class)

@use(App\Models\Reclamacion)

@php
    $r = $reclamacion;
    $fecha = fn ($valor) => $valor?->timezone('America/Lima')->format('d/m/Y H:i');
@endphp

<div class="reclamo-hoja">
    <div class="reclamo-hoja-cabecera">
        <div>
            <strong>{{ $settings->get('razon_social') ?? 'Imperial Parts Import S.A.C.' }}</strong>
            @if ($ruc = $settings->get('ruc'))<span>RUC {{ $ruc }}</span>@endif
            @if ($direccion = $settings->get('direccion'))<span>{{ $direccion }}</span>@endif
        </div>
        <dl>
            <div><dt>Hoja N.°</dt><dd>{{ $r->codigo }}</dd></div>
            <div><dt>Fecha</dt><dd>{{ $fecha($r->created_at) }}</dd></div>
        </dl>
    </div>

    <h3>1. Consumidor reclamante</h3>
    <dl class="reclamo-datos">
        <div><dt>Nombre</dt><dd>{{ $r->nombre_completo }}</dd></div>
        <div><dt>{{ Reclamacion::TIPOS_DOCUMENTO[$r->tipo_documento] ?? $r->tipo_documento }}</dt><dd>{{ $r->numero_documento }}</dd></div>
        <div class="ancho"><dt>Domicilio</dt><dd>{{ $r->domicilio }}</dd></div>
        <div><dt>Teléfono</dt><dd>{{ $r->telefono }}</dd></div>
        <div><dt>Correo</dt><dd>{{ $r->email }}</dd></div>
        @if ($r->menor_de_edad)
            <div class="ancho"><dt>Padre, madre o apoderado</dt><dd>{{ $r->apoderado }}</dd></div>
        @endif
    </dl>

    <h3>2. Bien contratado</h3>
    <dl class="reclamo-datos">
        <div><dt>Tipo</dt><dd>{{ Reclamacion::TIPOS_BIEN[$r->tipo_bien] ?? $r->tipo_bien }}</dd></div>
        <div><dt>Monto reclamado</dt><dd>{{ $r->monto !== null ? 'S/ '.number_format((float) $r->monto, 2) : 'No indicado' }}</dd></div>
        <div class="ancho"><dt>Descripción</dt><dd>{{ $r->descripcion_bien }}</dd></div>
    </dl>

    <h3>3. Detalle de la reclamación</h3>
    <dl class="reclamo-datos">
        <div class="ancho"><dt>Tipo</dt><dd>{{ Reclamacion::TIPOS[$r->tipo] ?? $r->tipo }}</dd></div>
        <div class="ancho"><dt>Detalle</dt><dd>{!! nl2br(e($r->detalle)) !!}</dd></div>
        <div class="ancho"><dt>Pedido</dt><dd>{!! nl2br(e($r->pedido)) !!}</dd></div>
    </dl>

    <h3>4. Respuesta del proveedor</h3>
    @if ($r->respondida)
        <dl class="reclamo-datos">
            <div><dt>Fecha de respuesta</dt><dd>{{ $fecha($r->respondido_at) }}</dd></div>
            <div class="ancho"><dt>Acciones adoptadas</dt><dd>{!! nl2br(e($r->respuesta)) !!}</dd></div>
        </dl>
    @else
        <p class="reclamo-pendiente">Responderemos a más tardar el {{ $r->fecha_limite->format('d/m/Y') }} ({{ Reclamacion::DIAS_HABILES_RESPUESTA }} días hábiles).</p>
    @endif
</div>
