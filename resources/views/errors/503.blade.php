@extends('errors.layout')
@section('codigo', '503')
@section('titulo', 'Volvemos en unos minutos')
@section('mensaje', 'Estamos haciendo mejoras en el sitio. Vuelve a intentarlo en unos minutos.')
@section('acciones')
    <button class="principal" type="button" onclick="location.reload()">Reintentar</button>
@endsection
