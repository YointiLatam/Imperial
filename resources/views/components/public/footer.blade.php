@props(['variant' => 'landing'])

@inject('settings', \App\Support\SiteSettings::class)

@php
    $direccion = $settings->get('direccion');
    $telefono = $settings->get('telefono');
    $correo = $settings->get('correo');

    // Una red sin enlace no se muestra.
    $redes = array_filter([
        'Facebook' => $settings->get('facebook'),
        'TikTok' => $settings->get('tiktok'),
        'Instagram' => $settings->get('instagram'),
    ]);
    $colores = ['Facebook' => 'bg-[#0d0a2c]', 'TikTok' => 'bg-[#c218c9]', 'Instagram' => 'bg-[#c97d1e]'];
@endphp

<footer id="contacto" class="site-footer">
    <div class="bg-naranja px-4 py-8">
        <div class="mx-auto flex max-w-3xl flex-col items-center gap-6 rounded-2xl bg-white p-6 md:flex-row">
            <img src="{{ asset('images/imperial-logo.png') }}" alt="" width="220" height="73" class="h-auto w-44 shrink-0">

            <div class="grow border-marino/40 text-center text-sm md:border-l md:pl-6 md:text-left">
                <h2 class="mb-2 text-lg font-extrabold uppercase">Hablemos</h2>
                @if ($direccion)
                    <p>{{ $direccion }}</p>
                @endif
                @if ($telefono)
                    <p class="mt-2">Teléfono:<br>
                        <a href="tel:{{ preg_replace('/[^\d+]/', '', $telefono) }}" class="hover:underline">{{ $telefono }}</a>
                    </p>
                @endif
                @if ($correo)
                    <p class="mt-2">Cotiza por correo:<br>
                        <a href="mailto:{{ $correo }}" class="break-all hover:underline">{{ $correo }}</a>
                    </p>
                @endif
                <p class="mt-2">Para flotas, talleres y distribuidores.</p>
            </div>

            @if ($redes)
                <ul class="flex shrink-0 gap-3">
                    @foreach ($redes as $red => $enlace)
                        <li>
                            <a href="{{ $enlace }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $red }}"
                               class="flex size-10 items-center justify-center rounded-full text-white transition hover:opacity-80 {{ $colores[$red] }}">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <p class="px-4 py-3 text-center text-xs font-bold uppercase">
        © Imperial Parts Import S.A.C. Todos los derechos reservados.<br>
        Desarrollado por Yointi Latam
        @if ($variant === 'landing')
            {{-- Crédito obligatorio del modelo 3D (CC BY 4.0). --}}
            <br><a href="/models/volvo-fmx/license.txt" target="_blank" rel="noopener" class="font-normal normal-case opacity-70">Modelo FMX: Nieve5677 · CC BY 4.0 · adaptado</a>
        @endif
    </p>
</footer>
