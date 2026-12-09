@props(['variant' => 'landing'])

@inject('settings', \App\Support\SiteSettings::class)

@php
    $direccion = $settings->get('direccion');
    $telefono = $settings->get('telefono');
    $correo = $settings->get('correo');

    // Los tres círculos se muestran siempre; sin enlace no llevan a ningún sitio.
    $redes = [
        'Facebook' => $settings->get('facebook'),
        'TikTok' => $settings->get('tiktok'),
        'Instagram' => $settings->get('instagram'),
    ];
    $colores = ['Facebook' => 'bg-[#0d0a2c]', 'TikTok' => 'bg-[#c218c9]', 'Instagram' => 'bg-[#c97d1e]'];
@endphp

<footer id="contacto" class="site-footer">
    <div class="bg-brand-orange px-4 py-8">
        <div class="mx-auto flex max-w-4xl flex-col items-center gap-6 rounded-2xl bg-white px-8 py-6 md:flex-row md:gap-8">
            <img src="{{ asset('images/imperial-logo-vertical.png') }}" alt="Imperial Parts Import SAC" width="317" height="334" class="h-auto w-28 shrink-0 md:mx-6">

            <div class="grow self-stretch border-t border-brand-navy/50 pt-5 text-center text-sm leading-snug md:border-t-0 md:border-l md:pt-1 md:pl-6 md:text-left">
                <h2 class="text-lg font-extrabold uppercase">Hablemos</h2>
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

            <ul class="flex shrink-0 gap-4 md:mr-4">
                @foreach ($redes as $red => $enlace)
                    <li>
                        <{{ $enlace ? 'a' : 'span' }}
                            @if ($enlace) href="{{ $enlace }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $red }}" @else role="img" aria-label="{{ $red }} (sin enlace)" @endif
                            class="flex size-10 items-center justify-center rounded-full {{ $colores[$red] }} {{ $enlace ? 'transition hover:opacity-80' : '' }}">
                            <svg class="size-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @switch($red)
                                    @case('Facebook')
                                        <path d="M17 3h-2.5A4.5 4.5 0 0 0 10 7.5V21M7 12h9" />
                                        @break
                                    @case('TikTok')
                                        <path d="M13 3v12.5a4 4 0 1 1-4-4M13 3c.5 3 2.5 4.8 6 5" />
                                        @break
                                    @case('Instagram')
                                        <rect x="3" y="3" width="18" height="18" rx="5" />
                                        <circle cx="12" cy="12" r="4" />
                                        <path d="M17.5 6.5h.01" />
                                        @break
                                @endswitch
                            </svg>
                        </{{ $enlace ? 'a' : 'span' }}>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="px-4 pt-3 pb-24 text-center text-xs font-extrabold uppercase md:pb-3">
        <a href="{{ route('reclamaciones.create') }}" class="libro-reclamaciones-enlace">
            <svg viewBox="0 0 48 48" aria-hidden="true"><path d="M8 7h26a4 4 0 0 1 4 4v30H12a4 4 0 0 1-4-4Z"/><path d="M8 37a4 4 0 0 1 4-4h26M15 15h16M15 21h12"/></svg>
            Libro de Reclamaciones
        </a>
        <br>
        © Todos los derechos reservados – Imperial Parts Import SAC. Desarrollado por <a href="https://yointi.com/" target="_blank" rel="noopener" class="creditos-yointi">Yointi Latam</a>
        @if ($variant === 'landing')
            {{-- Crédito obligatorio del modelo 3D (CC BY 4.0). --}}
            <br><a href="/models/volvo-fmx/license.txt" target="_blank" rel="noopener" class="font-normal normal-case opacity-70">Modelo FMX: Nieve5677 · CC BY 4.0 · adaptado</a>
        @endif
    </div>
</footer>
