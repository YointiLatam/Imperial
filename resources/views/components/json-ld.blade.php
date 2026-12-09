{{-- Datos estructurados para buscadores. JSON_HEX_TAG evita que un texto con "</script>" cierre la etiqueta. --}}
@props(['datos'])

<script type="application/ld+json">{!! json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
