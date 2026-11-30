<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

class StationAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $title,
        public string $detail,
        public bool $isResolved,
        public string $threadMessageId
    ) {}

    public function envelope(): Envelope
    {
        $subject = "[Estación Ambiental IT UCSC] {$this->title}";

        return new Envelope(
            subject: $this->isResolved ? "Re: {$subject}" : $subject,
        );
    }

    public function headers(): Headers
    {
        if (! $this->isResolved) {
            return new Headers(
                messageId: trim($this->threadMessageId, '<>'),
            );
        }

        return new Headers(
            references: [$this->threadMessageId],
            text: [
                'In-Reply-To' => $this->threadMessageId,
            ],
        );
    }

    public function content(): Content
    {
        $estado = $this->isResolved ? 'OPERATIVO / RESTABLECIDO' : 'ALERTA DE MONITOREO';
        $fecha  = now()->format('d/m/Y H:i:s');

        $cuerpo = "Estación Ambiental IT UCSC\n"
            . "Estado: {$estado}\n"
            . "Incidencia: {$this->title}\n"
            . "Detalle: {$this->detail}\n"
            . "Fecha y hora: {$fecha}\n\n"
            . "Este es un mensaje automático del sistema de telemetría ambiental.";

        return new Content(
            htmlString: nl2br(e($cuerpo)),
        );
    }
}