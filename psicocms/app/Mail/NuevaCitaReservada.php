<?php

namespace App\Mail;

use App\Models\Cita;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NuevaCitaReservada extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Cita $cita) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Nueva cita: '.$this->cita->paciente?->nombre_completo
            .' el '.$this->cita->fecha->translatedFormat('j \d\e F').' a las '.$this->cita->inicio);
    }

    public function content(): Content
    {
        return new Content(view: 'correos.nueva-cita');
    }
}
