@extends('errors.layout', ['volverAlPanel' => request()->is('admin', 'admin/*')])
@section('codigo', '403')
@section('titulo', 'No tienes acceso')
@section('mensaje', 'Tu cuenta no tiene permiso para ver esta página. Si crees que es un error, pide acceso a un administrador.')
