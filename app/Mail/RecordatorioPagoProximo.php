<?php

namespace App\Mail;

use App\Models\Tutor;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class RecordatorioPagoProximo extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Tutor      $tutor,
        public Collection $cargos,       // cargos próximos a vencer de todos sus jugadores
        public string     $nombreEquipo,
        public string     $colorPrimario = '#1a3a5c',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[{$this->nombreEquipo}] Recordatorio: pago próximo a vencer",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.recordatorio-pago-proximo');
    }
}
