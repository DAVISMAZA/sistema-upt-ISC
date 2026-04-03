<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReporteListo extends Mailable
{
    use Queueable, SerializesModels;

    // Definimos la variable como pública para que la vista la vea
    public $url;

    public function __construct($rutaArchivo)
    {
        // Generamos la URL pública del archivo
        $this->url = asset('storage/' . $rutaArchivo);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Tu reporte CSV está listo',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reporte-listo',
            // Pasamos la variable explícitamente a la vista
            with: [
                'url' => $this->url,
            ],
        );
    }
}