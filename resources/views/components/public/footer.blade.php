@props(['variant' => 'landing'])

@inject('settings', \App\Support\SiteSettings::class)

@php
    $direccion = $settings->get('direccion');
    $telefono = $settings->get('telefono');
    $correo = $settings->get('correo');
    $razonSocial = $settings->get('razon_social');
    $ruc = $settings->get('ruc');

    // Los tres círculos se muestran siempre; sin enlace no llevan a ningún sitio.
    $redes = [
        'Facebook' => $settings->get('facebook'),
        'TikTok' => $settings->get('tiktok'),
        'Instagram' => $settings->get('instagram'),
    ];
    // Colores oficiales de cada red.
    $fondos = [
        'Facebook' => 'bg-[#1877F2]',
        'TikTok' => 'bg-[#010101]',
        'Instagram' => 'bg-[radial-gradient(circle_at_30%_107%,#fdf497_0%,#fdf497_5%,#fd5949_45%,#d6249f_60%,#285aeb_90%)]',
    ];
@endphp

<footer id="contacto" class="site-footer">
    <div class="bg-brand-orange px-4 py-8">
        <div class="mx-auto flex max-w-4xl flex-col items-center gap-6 rounded-2xl bg-white px-8 py-6 md:flex-row md:gap-8">
            <img src="{{ asset('images/imperial-logo-vertical.png') }}" alt="Imperial Parts Import SAC" width="317" height="334" class="h-auto w-28 shrink-0 md:mx-6">

            <div class="grow self-stretch border-t border-brand-navy/50 pt-5 text-center text-sm leading-snug md:border-t-0 md:border-l md:pt-1 md:pl-6 md:text-left">
                <h2 class="text-lg font-extrabold uppercase">Hablemos</h2>
                @if ($razonSocial || $ruc)
                    <p class="mb-1 font-bold">{{ collect([$razonSocial, $ruc ? 'RUC '.$ruc : null])->filter()->implode(' · ') }}</p>
                @endif
                @if ($direccion)
                    <p>{{ $direccion }}</p>
                @endif
                <div class="mt-3">
                    @if ($telefono)
                        <div>Teléfono:<br>
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $telefono) }}" class="hover:underline">{{ $telefono }}</a>
                        </div>
                    @endif
                    @if ($correo)
                        <div>Correo:<br>
                            <a href="mailto:{{ $correo }}" class="break-all hover:underline">{{ $correo }}</a>
                        </div>
                    @endif
                </div>
            </div>

            <ul class="flex shrink-0 gap-3 md:mr-4">
                @foreach ($redes as $red => $enlace)
                    <li>
                        <{{ $enlace ? 'a' : 'span' }}
                            @if ($enlace) href="{{ $enlace }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $red }}" @else role="img" aria-label="{{ $red }} (sin enlace)" @endif
                            class="flex size-11 items-center justify-center rounded-full text-white shadow-md ring-2 ring-white {{ $fondos[$red] }} {{ $enlace ? 'transition duration-200 hover:-translate-y-1 hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-orange' : '' }}">
                            @switch($red)
                                @case('Facebook')
                                    <svg class="size-[22px]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                                    @break
                                @case('TikTok')
                                    <svg class="size-[22px]" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#25F4EE" transform="translate(-.9 -.7)" d="M16 8.245V15.5a6.5 6.5 0 1 1-6.5-6.5c.516 0 1.018.06 1.5.174v3.163A3.5 3.5 0 1 0 13 15.5V2h3a5 5 0 0 0 5 5v3a7.97 7.97 0 0 1-5-1.755Z"/>
                                        <path fill="#FE2C55" transform="translate(.9 .7)" d="M16 8.245V15.5a6.5 6.5 0 1 1-6.5-6.5c.516 0 1.018.06 1.5.174v3.163A3.5 3.5 0 1 0 13 15.5V2h3a5 5 0 0 0 5 5v3a7.97 7.97 0 0 1-5-1.755Z"/>
                                        <path fill="#fff" d="M16 8.245V15.5a6.5 6.5 0 1 1-6.5-6.5c.516 0 1.018.06 1.5.174v3.163A3.5 3.5 0 1 0 13 15.5V2h3a5 5 0 0 0 5 5v3a7.97 7.97 0 0 1-5-1.755Z"/>
                                    </svg>
                                    @break
                                @case('Instagram')
                                    <svg class="size-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5.5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r="1.1" fill="currentColor" stroke="none"/></svg>
                                    @break
                            @endswitch
                        </{{ $enlace ? 'a' : 'span' }}>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="px-4 pt-3 pb-24 text-center text-xs font-extrabold uppercase md:pb-3">
        © Todos los derechos reservados – Imperial Parts Import SAC. Desarrollado por <a href="https://yointi.com/" target="_blank" rel="noopener" class="creditos-yointi">Yointi Latam</a>
    </div>
</footer>
