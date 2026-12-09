<?php

namespace App\Mail;

use App\Models\Reclamacion;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Constancia que recibe el consumidor (y en copia oculta, la empresa).
 */
class ReclamacionRegistrada extends Mailable
{
    public function __construct(public Reclamacion $reclamacion) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Libro de Reclamaciones: hoja N.° {$this->reclamacion->codigo}");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.reclamacion-registrada');
    }
}
