@extends('layouts.public')

@section('contenido')
    {{-- Secciones con los id del menú. El contenido llega con las tarjetas F2 y F3. --}}
    <section id="inicio" class="bg-marino px-4 py-24 text-center text-white">
        <h1 class="text-2xl font-bold italic">Repuestos que mantienen tu flota en ruta.</h1>
    </section>

    <section id="catalogo" class="px-4 py-16 text-center">
        <h2 class="text-2xl font-extrabold">Encuentra tu repuesto</h2>
    </section>

    <section id="marcas" class="bg-crema px-4 py-16 text-center">
        <h2 class="text-2xl font-extrabold">Marcas para cada ruta</h2>
    </section>

    <section id="nosotros" class="bg-marino px-4 py-16 text-center text-white">
        <h2 class="text-2xl font-extrabold">El respaldo que mueve tu flota.</h2>
    </section>
@endsection
