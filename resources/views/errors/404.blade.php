@extends('errors.layout', ['volverAlPanel' => request()->is('admin', 'admin/*')])
@section('codigo', '404')
@section('titulo', 'No encontramos esta página')
@section('mensaje', 'Puede que el enlace esté mal escrito o que el repuesto ya no esté publicado. Busca lo que necesitas en el catálogo.')
@section('acciones')
    @if (request()->is('admin', 'admin/*'))
        <a class="principal" href="/admin">Ir al panel</a>
    @else
        <a class="principal" href="/#catalogo">Ver el catálogo</a>
        <a class="secundaria" href="/">Ir al inicio</a>
    @endif
@endsection
