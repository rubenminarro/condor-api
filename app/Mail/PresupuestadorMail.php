<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PresupuestadorMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $asunto;
    public $cuerpo;

    public function __construct($asunto,$cuerpo)
    {
        $this->asunto = $asunto;
        $this->cuerpo = $cuerpo;
    }

    public function build()
    {
        return $this->subject($this->asunto)
                    ->view('emails.presupuestador')
                    ->with('cuerpo', $this->cuerpo);
    }
}
