<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CorreoDePrueba extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $nombre) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Prueba de PsicoCMS: tu correo funciona');
    }

    public function content(): Content
    {
        return new Content(view: 'correos.prueba');
    }
}
