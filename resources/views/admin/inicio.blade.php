@extends('layouts.admin')

@section('titulo', 'Inicio')

@section('contenido')
    {{-- Imagen provisional: reemplazar por la foto oficial del equipo. --}}
    <img src="{{ asset('images/banner.svg') }}" alt="Imperial Parts Import SAC" style="width: 100%; height: auto;">
@endsection
