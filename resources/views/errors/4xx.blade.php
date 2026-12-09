@extends('errors.layout')
@section('codigo', $exception->getStatusCode())
@section('titulo', 'No pudimos atender la solicitud')
@section('mensaje', 'La dirección o los datos enviados no son válidos. Vuelve atrás e inténtalo de nuevo.')
