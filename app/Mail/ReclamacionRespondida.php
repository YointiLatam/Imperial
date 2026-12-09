<?php

namespace App\Mail;

use App\Models\Reclamacion;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Respuesta de la empresa al reclamo o queja.
 */
class ReclamacionRespondida extends Mailable
{
    public function __construct(public Reclamacion $reclamacion) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Respuesta a tu {$this->tipo()} N.° {$this->reclamacion->codigo}");
    }

    public function content(): Content
    {
        return new Content(view: 'mail.reclamacion-respondida');
    }

    private function tipo(): string
    {
        return mb_strtolower(Reclamacion::TIPOS[$this->reclamacion->tipo] ?? 'reclamo');
    }
}
