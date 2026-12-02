@props(['mensaje' => null])

@inject('settings', \App\Support\SiteSettings::class)

@php
    $numero = preg_replace('/\D/', '', $settings->get('whatsapp') ?? '');
    $mensaje ??= 'Hola, quisiera hacer una consulta';
@endphp

{{-- Sin número configurado no se muestra el botón. --}}
@if ($numero !== '')
    <a href="https://wa.me/{{ $numero }}?text={{ rawurlencode($mensaje) }}" target="_blank" rel="noopener noreferrer"
       aria-label="Escríbenos por WhatsApp"
       class="fixed right-4 bottom-4 z-50 flex size-14 items-center justify-center rounded-full bg-[#25d366] text-white shadow-lg transition hover:scale-105">
        <svg class="size-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3 21l1.7-5A8.5 8.5 0 1 1 8 19.3L3 21Z" />
        </svg>
    </a>
@endif
