@php
    // Las anclas apuntan al inicio, para que el menú funcione también desde otras páginas.
    $inicio = request()->is('/') ? '' : url('/');
    $enlaces = [
        'Inicio' => '#inicio',
        'Catálogo' => '#catalogo',
        'Marcas' => '#marcas',
        'Nosotros' => '#nosotros',
        'Contáctanos' => '#contacto',
    ];
@endphp

<header class="sticky top-0 z-40 bg-white shadow-md">
    <div class="relative mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
        <a href="{{ url('/') }}">
            <img src="{{ asset('images/logo-horizontal.png') }}" alt="Imperial Parts Import SAC" width="137" height="37">
        </a>

        <button type="button" class="rounded p-2 lg:hidden" data-menu-boton aria-expanded="false" aria-controls="menu-principal">
            <span class="sr-only">Menú</span>
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <nav id="menu-principal" data-menu aria-label="Principal"
             class="absolute inset-x-0 top-full hidden border-t border-gray-100 bg-white shadow-md lg:static lg:block lg:border-0 lg:shadow-none">
            <ul class="flex flex-col p-2 text-sm font-medium lg:flex-row lg:items-center lg:gap-1 lg:p-0">
                @foreach ($enlaces as $texto => $ancla)
                    <li><a href="{{ $inicio.$ancla }}" class="block rounded px-3 py-2 hover:text-naranja-oscuro">{{ $texto }}</a></li>
                @endforeach
                <li><a href="{{ url('/login') }}" class="block rounded px-3 py-2 hover:text-naranja-oscuro">Ingresar</a></li>
            </ul>
        </nav>
    </div>
</header>
