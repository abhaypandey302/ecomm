<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LoginAlert extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public User $user;
    public string $loginTime;
    public string $ip;
    public ?string $userAgent;

    public function __construct(User $user, string $ip, ?string $userAgent = null)
    {
        $this->user = $user;
        $this->loginTime = now()->format('F d, Y \a\t g:i A T');
        $this->ip = $ip;
        $this->userAgent = $userAgent;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Login to Your GoShop Account',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.login-alert',
        );
    }
}
