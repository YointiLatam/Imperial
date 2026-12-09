@include('mail.partials.reclamacion', [
    'titulo' => 'Respuesta a tu '.mb_strtolower(\App\Models\Reclamacion::TIPOS[$reclamacion->tipo]),
    'intro' => 'Respondimos tu hoja N.° '.$reclamacion->codigo.'. Abajo encontrarás nuestra respuesta junto con los datos que registraste.',
])
