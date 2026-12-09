@extends('errors.layout')
@section('codigo', '500')
@section('titulo', 'Algo salió mal')
@section('mensaje', 'Tuvimos un problema al cargar esta página. Ya quedó registrado; inténtalo de nuevo en unos minutos.')
@section('acciones')
    <button class="principal" type="button" onclick="location.reload()">Reintentar</button>
    <a class="secundaria" href="/">Ir al inicio</a>
@endsection
