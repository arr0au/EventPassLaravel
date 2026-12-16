<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;

class JornadaQrMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $loginUrl;

    public string $qrCid = 'qr-jornada@eventpass.duckdns.org';

    /**
     * @param  array<int, array{nom: ?string, data: ?string, horari: string, ubicacio: string}>  $actes
     * @param  array<int, array{etiqueta: string, url: string}>  $partylanEnllacos
     */
    public function __construct(
        public string $nomComplet,
        public array $actes,
        public bool $accesLliure = false,
        public ?string $qrPng = null,
        public ?string $usuari = null,
        public ?string $contrasenya = null,
        public array $partylanEnllacos = [],
        public ?string $assumpte = null,
    ) {
        $this->loginUrl = (string) config('services.jornada.login_url', 'https://eventpass.duckdns.org/login');

        if ($this->qrPng !== null) {
            $qrPng = $this->qrPng;
            $qrCid = $this->qrCid;

            $this->withSymfonyMessage(function (Email $email) use ($qrPng, $qrCid): void {
                $part = (new DataPart($qrPng, 'QR-Jornada-Solidaria.png', 'image/png'))
                    ->asInline()
                    ->setContentId($qrCid);
                $part->getHeaders()->addTextHeader('X-Attachment-Id', $qrCid);

                $email->addPart($part);
            });
        }
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->assumpte ?: 'El teu QR per a la Jornada Solidària 2026-2027',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.jornada_qr',
            text: 'emails.jornada_qr_text',
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
