<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $userName;
    public string $userEmail;
    public float $amount;
    public ?string $description;
    public string $actionUrl;

    public function __construct(string $userName, string $userEmail, float $amount, ?string $description, string $actionUrl)
    {
        $this->userName = $userName;
        $this->userEmail = $userEmail;
        $this->amount = $amount;
        $this->description = $description;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Potwierdzenie płatności od ' . $this->userName . ' | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-confirmation');
    }

    public function attachments(): array
    {
        return [];
    }
}
