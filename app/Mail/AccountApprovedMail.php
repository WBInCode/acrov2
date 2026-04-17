<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $userName;
    public string $loginUrl;

    public function __construct(string $userName, string $loginUrl)
    {
        $this->userName = $userName;
        $this->loginUrl = $loginUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Twoje konto zostało aktywowane | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.account-approved');
    }

    public function attachments(): array
    {
        return [];
    }
}
