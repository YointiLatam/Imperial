@props(['mensaje' => null])

@inject('settings', \App\Support\SiteSettings::class)

@php
    $numero = preg_replace('/\D/', '', $settings->get('whatsapp') ?? '');
    $mensaje ??= 'Hola, quisiera hacer una consulta';
@endphp

{{-- El botón se ve siempre; sin número configurado avisa que estará disponible pronto. --}}
<div class="floating-whatsapp">
    @if ($numero !== '')
        <a class="floating-whatsapp-link" href="https://wa.me/{{ $numero }}?text={{ rawurlencode($mensaje) }}" target="_blank" rel="noopener noreferrer" aria-label="Consultar a Imperial por WhatsApp">
            <img src="/images/brands/whatsapp.svg" width="30" height="30" alt="">
        </a>
    @else
        <button type="button" class="floating-whatsapp-link floating-whatsapp-button" aria-label="Contacto por WhatsApp" aria-describedby="floating-whatsapp-status">
            <img src="/images/brands/whatsapp.svg" width="30" height="30" alt="">
        </button>
        <p id="floating-whatsapp-status" role="status" hidden>El número de WhatsApp estará disponible próximamente.</p>
    @endif
</div>
