@extends('layouts.public', ['publicVariant' => 'detail'])

@section('title', 'Reclamo registrado — Imperial Parts Import SAC')
@section('robots', 'noindex, nofollow')
@section('body-class', 'reclamos-page')

@section('head')
    @vite(['resources/css/app.css', 'resources/js/libro-reclamaciones.js'])
@endsection

@section('content')
<main class="reclamos-main">
    <div class="reclamos-exito" role="status">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m7.5 12.5 3 3 6-6.5"/></svg>
        <div>
            <h1>Registramos tu {{ mb_strtolower(\App\Models\Reclamacion::TIPOS[$reclamacion->tipo]) }}</h1>
            <p>Tu hoja es la <strong>N.° {{ $reclamacion->codigo }}</strong>. Enviamos una copia a <strong>{{ $reclamacion->email }}</strong>. Guarda este número para cualquier consulta.</p>
        </div>
    </div>

    <x-reclamacion-hoja :reclamacion="$reclamacion" />

    <div class="reclamos-acciones">
        <button type="button" class="reclamos-enviar" data-imprimir>Imprimir o guardar en PDF</button>
        <a class="profile-secondary" href="/">Volver al inicio</a>
    </div>
</main>
@endsection
