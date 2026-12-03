@php
    $number = preg_replace('/\D/', '', (string) config('site.whatsapp_number'));
    $whatsappUrl = $number ? 'https://wa.me/'.$number.'?text='.rawurlencode(config('site.whatsapp_message')) : null;
@endphp
<div class="floating-whatsapp">
    @if ($whatsappUrl)
    <a class="floating-whatsapp-link" href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Consultar a Imperial por WhatsApp">
        <img src="/images/brands/whatsapp.svg" width="30" height="30" alt="">
    </a>
    @else
    <button type="button" class="floating-whatsapp-link floating-whatsapp-button" aria-label="Información de contacto por WhatsApp" aria-describedby="floating-whatsapp-status">
        <img src="/images/brands/whatsapp.svg" width="30" height="30" alt="">
    </button>
    <p id="floating-whatsapp-status" role="status" hidden>El número de WhatsApp estará disponible próximamente.</p>
    @endif
</div>
