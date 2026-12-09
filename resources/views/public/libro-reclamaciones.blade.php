@extends('layouts.public', ['publicVariant' => 'detail'])

@section('title', 'Libro de Reclamaciones — Imperial Parts Import SAC')
@section('description', 'Libro de Reclamaciones virtual de Imperial Parts Import SAC. Registra tu reclamo o queja; te responderemos en un plazo máximo de 15 días hábiles.')
@section('body-class', 'reclamos-page')

@section('head')
    @vite(['resources/css/app.css', 'resources/js/libro-reclamaciones.js'])
@endsection

@inject('settings', \App\Support\SiteSettings::class)

@use(App\Models\Reclamacion)

@php
    $campo = fn (string $nombre) => $errors->has($nombre) ? 'aria-invalid=true aria-describedby='.$nombre.'-error' : '';
@endphp

@section('content')
<main class="reclamos-main">
    <p class="profile-breadcrumb"><a href="/">Inicio</a> / <span>Libro de Reclamaciones</span></p>

    <div class="reclamos-titulo">
        <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 7h26a4 4 0 0 1 4 4v30H12a4 4 0 0 1-4-4Z"/><path d="M8 37a4 4 0 0 1 4-4h26M15 15h16M15 21h12"/></svg>
        <div>
            <h1>Libro de Reclamaciones</h1>
            <p>Hoja de reclamación virtual. Conforme al Código de Protección y Defensa del Consumidor.</p>
        </div>
    </div>

    <div class="reclamos-empresa">
        <div><span>Proveedor</span><strong>{{ $settings->get('razon_social') ?? 'Imperial Parts Import S.A.C.' }}</strong></div>
        @if ($ruc = $settings->get('ruc'))
            <div><span>RUC</span><strong>{{ $ruc }}</strong></div>
        @endif
        @if ($direccion = $settings->get('direccion'))
            <div><span>Dirección</span><strong>{{ $direccion }}</strong></div>
        @endif
        <div><span>Fecha</span><strong>{{ now()->timezone('America/Lima')->format('d/m/Y') }}</strong></div>
    </div>

    @if ($errors->any())
        <div class="reclamos-errores" role="alert" tabindex="-1" id="reclamos-errores">
            <strong>Revisa los campos marcados.</strong> Hay {{ $errors->count() }} {{ $errors->count() === 1 ? 'dato por corregir' : 'datos por corregir' }}.
        </div>
    @endif

    <form class="reclamos-form" method="POST" action="{{ route('reclamaciones.store') }}" novalidate>
        @csrf
        <div class="reclamos-trampa" aria-hidden="true">
            <label>No llenar <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label>
        </div>

        <fieldset>
            <legend><span>1</span> Identificación del consumidor reclamante</legend>
            <div class="reclamos-campos">
                <label>Nombres
                    <input name="nombres" value="{{ old('nombres') }}" maxlength="120" autocomplete="given-name" required {!! $campo('nombres') !!}>
                    @error('nombres')<span class="reclamos-error" id="nombres-error">{{ $message }}</span>@enderror
                </label>
                <label>Apellidos
                    <input name="apellidos" value="{{ old('apellidos') }}" maxlength="120" autocomplete="family-name" required {!! $campo('apellidos') !!}>
                    @error('apellidos')<span class="reclamos-error" id="apellidos-error">{{ $message }}</span>@enderror
                </label>
                <label>Tipo de documento
                    <select name="tipo_documento" required {!! $campo('tipo_documento') !!}>
                        @foreach (Reclamacion::TIPOS_DOCUMENTO as $valor => $texto)
                            <option value="{{ $valor }}" @selected(old('tipo_documento', 'DNI') === $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                    @error('tipo_documento')<span class="reclamos-error" id="tipo_documento-error">{{ $message }}</span>@enderror
                </label>
                <label>Número de documento
                    <input name="numero_documento" value="{{ old('numero_documento') }}" maxlength="20" autocomplete="off" required {!! $campo('numero_documento') !!}>
                    @error('numero_documento')<span class="reclamos-error" id="numero_documento-error">{{ $message }}</span>@enderror
                </label>
                <label class="ancho">Domicilio
                    <input name="domicilio" value="{{ old('domicilio') }}" maxlength="255" autocomplete="street-address" required {!! $campo('domicilio') !!}>
                    @error('domicilio')<span class="reclamos-error" id="domicilio-error">{{ $message }}</span>@enderror
                </label>
                <label>Teléfono
                    <input name="telefono" type="tel" value="{{ old('telefono') }}" maxlength="30" inputmode="tel" autocomplete="tel" required {!! $campo('telefono') !!}>
                    @error('telefono')<span class="reclamos-error" id="telefono-error">{{ $message }}</span>@enderror
                </label>
                <label>Correo electrónico
                    <input name="email" type="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" required {!! $campo('email') !!}>
                    @error('email')<span class="reclamos-error" id="email-error">{{ $message }}</span>@enderror
                </label>
                <label class="ancho reclamos-check">
                    <input type="checkbox" name="menor_de_edad" value="1" id="menor-de-edad" @checked(old('menor_de_edad'))> Soy menor de edad
                </label>
                <label class="ancho" id="campo-apoderado" @unless (old('menor_de_edad') || $errors->has('apoderado')) hidden @endunless>Nombre del padre, madre o apoderado
                    <input name="apoderado" value="{{ old('apoderado') }}" maxlength="240" autocomplete="off" {!! $campo('apoderado') !!}>
                    @error('apoderado')<span class="reclamos-error" id="apoderado-error">{{ $message }}</span>@enderror
                </label>
            </div>
        </fieldset>

        <fieldset>
            <legend><span>2</span> Identificación del bien contratado</legend>
            <div class="reclamos-campos">
                <div class="reclamos-opciones" role="radiogroup" aria-label="Producto o servicio">
                    @foreach (Reclamacion::TIPOS_BIEN as $valor => $texto)
                        <label><input type="radio" name="tipo_bien" value="{{ $valor }}" @checked(old('tipo_bien', 'producto') === $valor)> {{ $texto }}</label>
                    @endforeach
                </div>
                <label>Monto reclamado (S/) <small>opcional</small>
                    <input name="monto" value="{{ old('monto') }}" inputmode="decimal" maxlength="14" placeholder="0.00" autocomplete="off" {!! $campo('monto') !!}>
                    @error('monto')<span class="reclamos-error" id="monto-error">{{ $message }}</span>@enderror
                </label>
                <label class="ancho">Descripción del producto o servicio
                    <textarea name="descripcion_bien" rows="3" maxlength="1000" placeholder="Por ejemplo: compresora de aire WABCO, código 1234567890" required {!! $campo('descripcion_bien') !!}>{{ old('descripcion_bien') }}</textarea>
                    @error('descripcion_bien')<span class="reclamos-error" id="descripcion_bien-error">{{ $message }}</span>@enderror
                </label>
            </div>
        </fieldset>

        <fieldset>
            <legend><span>3</span> Detalle de la reclamación y pedido</legend>
            <div class="reclamos-campos">
                <div class="reclamos-tipos ancho" role="radiogroup" aria-label="Tipo">
                    @foreach (Reclamacion::TIPOS as $valor => $texto)
                        <label>
                            <input type="radio" name="tipo" value="{{ $valor }}" @checked(old('tipo', 'reclamo') === $valor)>
                            <span><strong>{{ $texto }}</strong>{{ Reclamacion::DEFINICIONES[$valor] }}</span>
                        </label>
                    @endforeach
                </div>
                <label class="ancho">Detalle
                    <textarea name="detalle" rows="5" maxlength="3000" placeholder="Cuéntanos qué pasó" required {!! $campo('detalle') !!}>{{ old('detalle') }}</textarea>
                    @error('detalle')<span class="reclamos-error" id="detalle-error">{{ $message }}</span>@enderror
                </label>
                <label class="ancho">Pedido
                    <textarea name="pedido" rows="3" maxlength="2000" placeholder="¿Qué solución esperas?" required {!! $campo('pedido') !!}>{{ old('pedido') }}</textarea>
                    @error('pedido')<span class="reclamos-error" id="pedido-error">{{ $message }}</span>@enderror
                </label>
            </div>
        </fieldset>

        <div class="reclamos-legal">
            <p>La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para interponer una denuncia ante el INDECOPI.</p>
            <p>El proveedor deberá dar respuesta al reclamo o queja en un plazo no mayor a {{ Reclamacion::DIAS_HABILES_RESPUESTA }} días hábiles. Te enviaremos una copia de esta hoja a tu correo.</p>
        </div>

        <label class="reclamos-check reclamos-acepta">
            <input type="checkbox" name="acepta" value="1" required @checked(old('acepta')) {!! $campo('acepta') !!}>
            Declaro que los datos consignados son correctos y autorizo su uso para atender mi reclamo o queja.
        </label>
        @error('acepta')<span class="reclamos-error" id="acepta-error">{{ $message }}</span>@enderror
        @error('sitio_web')<span class="reclamos-error">{{ $message }}</span>@enderror

        <button class="reclamos-enviar" type="submit">Enviar hoja de reclamación</button>
    </form>
</main>
@endsection
