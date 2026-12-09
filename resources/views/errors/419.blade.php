@extends('errors.layout')
@section('codigo', '419')
@section('titulo', 'La sesión expiró')
@section('mensaje', 'Pasó mucho tiempo sin actividad y, por seguridad, el formulario dejó de ser válido. Vuelve a cargar la página e inténtalo de nuevo.')
@section('acciones')
    <button class="principal" type="button" onclick="history.length > 1 ? history.back() : location.assign('/')">Volver e intentar de nuevo</button>
    <a class="secundaria" href="/">Ir al inicio</a>
@endsection
