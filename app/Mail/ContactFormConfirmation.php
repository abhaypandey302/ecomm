<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormConfirmation extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $name;
    public string $subject;
    public string $messageContent;

    public function __construct(string $name, string $subject, string $messageContent)
    {
        $this->name = $name;
        $this->subject = $subject;
        $this->messageContent = $messageContent;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'We Received Your Message - GoShop',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-form-confirmation',
        );
    }
}
