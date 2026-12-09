@include('mail.partials.reclamacion', [
    'titulo' => 'Registramos tu '.mb_strtolower(\App\Models\Reclamacion::TIPOS[$reclamacion->tipo]),
    'intro' => 'Esta es la copia de tu hoja del Libro de Reclamaciones. Te responderemos a más tardar el '.$reclamacion->fecha_limite->format('d/m/Y').' ('.\App\Models\Reclamacion::DIAS_HABILES_RESPUESTA.' días hábiles).',
])
