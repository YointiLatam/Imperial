@props(['variant' => 'landing'])
    <section id="contacto" class="contact-section {{ $variant === 'login' ? 'login-footer' : '' }}" aria-labelledby="contact-title">
        <div class="contact-heading"><div><p class="eyebrow dark"><span></span> CONTACTO</p><h2 id="contact-title">Sigamos en movimiento</h2></div><a class="contact-button" href="mailto:contacto@imperialpartsimport.com"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 6 9 7 9-7"/></svg> Escríbenos</a></div>
        <footer class="site-footer">
            <div class="footer-main"><a class="brand footer-brand" href="/#inicio" aria-label="Imperial, volver al inicio"><x-public.logo /></a>
            <div class="footer-contact"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg> Lima, Perú</span><a href="tel:+51987654321"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 3 3 5-3 2c1 3 4 6 7 7l2-3 5 3c0 3-2 5-5 4C9 19 5 15 3 8 2 5 4 3 7 3Z"/></svg> +51 987 654 321</a><a href="mailto:contacto@imperialpartsimport.com"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="m3 6 9 7 9-7"/></svg><span>contacto@imperialpartsimport.com</span></a></div>
            @php($socialLinks = array_filter(config('site.socials', [])))
            @if (count($socialLinks))
            <div class="footer-socials" aria-label="Redes sociales">
                @foreach ($socialLinks as $network => $url)
                <a class="social-icon" href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($network) }}"><img src="/images/brands/{{ $network }}.svg" width="23" height="23" alt=""></a>
                @endforeach
            </div>
            @endif
            </div>
            <div class="footer-bottom"><span>© Imperial Parts Import SAC. Todos los derechos reservados.</span><span>Desarrollado por <strong>Yointi</strong>@if ($variant !== 'login') · <a href="/models/volvo-fmx/license.txt" target="_blank" rel="noopener">Modelo FMX: Nieve5677 · CC BY 4.0 · adaptado</a>@endif</span></div>
        @if ($variant === 'login')
<p class="login-photo-credit" style="font-size:10px;color:#6e7c8d;margin:0;padding:0 0 12px">Foto: <a href="https://commons.wikimedia.org/wiki/File:Volvo_FH_(2024).jpg" target="_blank" rel="noopener">Lars Ardarve / Volvo Trucks</a> · <a href="https://creativecommons.org/licenses/by-sa/4.0/" target="_blank" rel="noopener">CC BY-SA 4.0</a> · encuadre adaptado</p>
@endif
</footer>
    </section>