{{-- Correo del Libro de Reclamaciones. Estilos en línea: los clientes de correo ignoran <style>. --}}
@inject('settings', \App\Support\SiteSettings::class)
@use(App\Models\Reclamacion)
@php
    $r = $reclamacion;
    $fila = 'padding:8px 0;border-top:1px solid #e7ecf2;vertical-align:top;';
    $etiqueta = $fila.'width:38%;color:#5f6d80;font-size:13px;';
    $valor = $fila.'color:#14253b;font-size:14px;';
    $filas = [
        '1. Consumidor reclamante' => array_filter([
            'Nombre' => $r->nombre_completo,
            Reclamacion::TIPOS_DOCUMENTO[$r->tipo_documento] ?? 'Documento' => $r->numero_documento,
            'Domicilio' => $r->domicilio,
            'Teléfono' => $r->telefono,
            'Correo' => $r->email,
            'Padre, madre o apoderado' => $r->menor_de_edad ? $r->apoderado : null,
        ]),
        '2. Bien contratado' => [
            'Tipo' => Reclamacion::TIPOS_BIEN[$r->tipo_bien] ?? $r->tipo_bien,
            'Monto reclamado' => $r->monto !== null ? 'S/ '.number_format((float) $r->monto, 2) : 'No indicado',
            'Descripción' => $r->descripcion_bien,
        ],
        '3. Detalle de la reclamación' => [
            'Tipo' => Reclamacion::TIPOS[$r->tipo] ?? $r->tipo,
            'Detalle' => $r->detalle,
            'Pedido' => $r->pedido,
        ],
    ];
    if ($r->respondida) {
        $filas['4. Respuesta del proveedor'] = [
            'Fecha de respuesta' => $r->respondido_at->timezone('America/Lima')->format('d/m/Y H:i'),
            'Acciones adoptadas' => $r->respuesta,
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $titulo }}</title></head>
<body style="margin:0;padding:24px 12px;background:#f5f7fa;font-family:Arial,Helvetica,sans-serif;color:#14253b;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:9px;overflow:hidden;border:1px solid #d4dce6;">
        <tr><td style="background:#001f3f;padding:20px 24px;color:#ffffff;">
            <div style="font-size:12px;letter-spacing:.12em;color:#fc780b;font-weight:bold;">LIBRO DE RECLAMACIONES</div>
            <div style="font-size:22px;font-weight:bold;margin-top:6px;">{{ $titulo }}</div>
            <div style="font-size:14px;margin-top:6px;color:#a9b9cd;">Hoja N.° {{ $r->codigo }} · {{ $r->created_at->timezone('America/Lima')->format('d/m/Y H:i') }}</div>
        </td></tr>
        <tr><td style="padding:20px 24px 4px;font-size:15px;line-height:1.5;">
            <p style="margin:0 0 6px;">Hola {{ $r->nombres }}:</p>
            <p style="margin:0;">{{ $intro }}</p>
        </td></tr>
        @foreach ($filas as $seccion => $datos)
            <tr><td style="padding:16px 24px 0;">
                <div style="font-weight:bold;font-size:15px;margin-bottom:4px;">{{ $seccion }}</div>
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    @foreach ($datos as $campo => $dato)
                        <tr><td style="{{ $etiqueta }}">{{ $campo }}</td><td style="{{ $valor }}">{!! nl2br(e($dato)) !!}</td></tr>
                    @endforeach
                </table>
            </td></tr>
        @endforeach
        <tr><td style="padding:20px 24px;font-size:12px;line-height:1.5;color:#5f6d80;">
            <p style="margin:0 0 8px;">La formulación del reclamo no impide acudir a otras vías de solución de controversias ni es requisito previo para interponer una denuncia ante el INDECOPI.</p>
            <p style="margin:0;"><strong>{{ $settings->get('razon_social') ?? 'Imperial Parts Import S.A.C.' }}</strong>@if ($ruc = $settings->get('ruc')) · RUC {{ $ruc }}@endif @if ($direccion = $settings->get('direccion')) · {{ $direccion }}@endif</p>
        </td></tr>
    </table>
</body>
</html>
