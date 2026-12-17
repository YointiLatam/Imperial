@props(['mensaje' => null])

@inject('settings', \App\Support\SiteSettings::class)

@php
    $numero = preg_replace('/\D/', '', $settings->get('whatsapp') ?? '');
    $numero2 = preg_replace('/\D/', '', $settings->get('whatsapp_2') ?? '');
    $mensaje ??= 'Hola, quisiera hacer una consulta';
    $enlace = fn (string $n) => 'https://wa.me/'.$n.'?text='.rawurlencode($mensaje);
@endphp

{{-- El botón 1 se ve siempre; sin número avisa que estará disponible pronto. El 2 solo si tiene número. --}}
<div class="floating-whatsapp">
    @if ($numero2 !== '')
        <a class="floating-whatsapp-link" href="{{ $enlace($numero2) }}" target="_blank" rel="noopener noreferrer" aria-label="Consultar a Imperial por WhatsApp 2">
            <img src="/images/brands/whatsapp.svg" width="30" height="30" alt="">
            <span class="floating-whatsapp-numero" aria-hidden="true">2</span>
        </a>
    @endif
    @if ($numero !== '')
        <a class="floating-whatsapp-link" href="{{ $enlace($numero) }}" target="_blank" rel="noopener noreferrer" aria-label="Consultar a Imperial por WhatsApp{{ $numero2 !== '' ? ' 1' : '' }}">
            <img src="/images/brands/whatsapp.svg" width="30" height="30" alt="">
            @if ($numero2 !== '') <span class="floating-whatsapp-numero" aria-hidden="true">1</span> @endif
        </a>
    @else
        <button type="button" class="floating-whatsapp-link floating-whatsapp-button" aria-label="Contacto por WhatsApp" aria-describedby="floating-whatsapp-status">
            <img src="/images/brands/whatsapp.svg" width="30" height="30" alt="">
        </button>
        <p id="floating-whatsapp-status" role="status" hidden>El número de WhatsApp estará disponible próximamente.</p>
    @endif
</div>
