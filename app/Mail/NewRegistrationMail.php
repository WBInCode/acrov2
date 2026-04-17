<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $registeredName;
    public string $registeredEmail;
    public string $actionUrl;

    public function __construct(string $registeredName, string $registeredEmail, string $actionUrl)
    {
        $this->registeredName = $registeredName;
        $this->registeredEmail = $registeredEmail;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nowa rejestracja: ' . $this->registeredName . ' | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-registration');
    }

    public function attachments(): array
    {
        return [];
    }
}
