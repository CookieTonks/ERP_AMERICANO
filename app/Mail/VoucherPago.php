<?php

namespace App\Mail;

use App\Models\Pago;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VoucherPago extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Pago   $pago,
        public float  $saldoNuevo,
        public string $nombreEquipo,
        public string $colorPrimario = '#1a3a5c',
    ) {}

    public function envelope(): Envelope
    {
        $jugador = $this->pago->cargo->jugador->nombre ?? '';
        return new Envelope(
            subject: "[{$this->nombreEquipo}] Comprobante de pago – {$jugador}",
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.voucher-pago');
    }
}
