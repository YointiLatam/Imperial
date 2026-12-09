{{-- Botón junto a la ficha del producto. Igual que el flotante: se ve aunque falte el número. --}}
@props(['mensaje'])

@inject('settings', \App\Support\SiteSettings::class)

@php($numero = preg_replace('/\D/', '', $settings->get('whatsapp') ?? ''))

<div class="ficha-whatsapp">
    @if ($numero !== '')
        <a class="ficha-whatsapp-link" href="https://wa.me/{{ $numero }}?text={{ rawurlencode($mensaje) }}" target="_blank" rel="noopener noreferrer">
            <img src="/images/brands/whatsapp.svg" width="22" height="22" alt="">
            Consultar por WhatsApp
        </a>
    @else
        <button type="button" class="ficha-whatsapp-link" data-aviso="ficha-whatsapp-aviso" aria-describedby="ficha-whatsapp-aviso">
            <img src="/images/brands/whatsapp.svg" width="22" height="22" alt="">
            Consultar por WhatsApp
        </button>
        <p id="ficha-whatsapp-aviso" role="status" hidden>El número de WhatsApp estará disponible próximamente.</p>
    @endif
</div>
