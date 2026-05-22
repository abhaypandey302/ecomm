<?php

namespace App\Mail;

use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewsletterPromotional extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public NewsletterSubscriber $subscriber;
    public string $subjectLine;
    public string $bodyContent;

    public function __construct(NewsletterSubscriber $subscriber, string $subject, string $body)
    {
        $this->subscriber = $subscriber;
        $this->subjectLine = $subject;
        $this->bodyContent = $body;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subjectLine,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.newsletter-promotional',
        );
    }
}
