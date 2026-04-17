<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $status;
    public float $amount;
    public ?string $adminNote;
    public string $actionUrl;

    public function __construct(string $status, float $amount, ?string $adminNote, string $actionUrl)
    {
        $this->status = $status;
        $this->amount = $amount;
        $this->adminNote = $adminNote;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        $label = $this->status === 'approved' ? 'zatwierdzona' : 'odrzucona';
        return new Envelope(
            subject: 'Płatność ' . $label . ' | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.payment-status');
    }

    public function attachments(): array
    {
        return [];
    }
}
