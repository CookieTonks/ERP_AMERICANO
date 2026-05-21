<?php

namespace App\Mail;

use App\Models\Partido;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RecordatorioPartido extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Partido $partido,
        public string  $nombreEquipo,
        public string  $colorPrimario = '#1a3a5c',
    ) {}

    public function envelope(): Envelope
    {
        $fecha = $this->partido->fecha->translatedFormat('l d \d\e F');
        return new Envelope(
            subject: "[{$this->nombreEquipo}] ¡Partido mañana! vs {$this->partido->rival} · {$fecha}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.recordatorio-partido');
    }
}
