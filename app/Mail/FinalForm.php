<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FinalForm extends Mailable
{
    use Queueable, SerializesModels;

    public $bodyMessage;
    public $out;
    public $in;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($body, $out, $in)
    {
        $this->bodyMessage = $body;
        $this->out = $out;
        $this->in = $in;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Конструктор дверей',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'mail',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        $out = public_path(ltrim($this->out, '/'));
        $in = public_path(ltrim($this->in, '/'));
        return [$out, $in];
    }
}
