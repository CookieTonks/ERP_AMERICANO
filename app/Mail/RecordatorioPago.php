<?php

namespace App\Mail;

use App\Models\Tutor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class RecordatorioPago extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Tutor      $tutor,
        public Collection $jugadores,
        public string     $nombreEquipo,
        public string     $colorPrimario = '#1a3a5c',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Recordatorio de pago pendiente – ' . $this->nombreEquipo,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.recordatorio-pago',
        );
    }
}
