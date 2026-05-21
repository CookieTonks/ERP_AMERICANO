<?php

namespace App\Mail;

use App\Models\Partido;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResultadoPartido extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Partido $partido,
        public string  $nombreEquipo,
        public string  $colorPrimario = '#1a3a5c',
    ) {}

    public function envelope(): Envelope
    {
        $resultado = match($this->partido->resultado) {
            'ganado' => '🏆 ¡Victoria!',
            'perdido' => 'Resultado: Derrota',
            'empate'  => 'Resultado: Empate',
            default   => 'Resultado del partido',
        };

        return new Envelope(
            subject: "[{$this->nombreEquipo}] {$resultado} vs {$this->partido->rival}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.resultado-partido');
    }
}
