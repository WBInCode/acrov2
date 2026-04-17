<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $userName;
    public float $amount;
    public ?string $dueDate;
    public ?string $periodLabel;
    public ?string $description;
    public string $actionUrl;

    public function __construct(string $userName, float $amount, ?string $dueDate, ?string $periodLabel, ?string $description, string $actionUrl)
    {
        $this->userName = $userName;
        $this->amount = $amount;
        $this->dueDate = $dueDate;
        $this->periodLabel = $periodLabel;
        $this->description = $description;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nowa płatność: ' . number_format($this->amount, 2) . ' PLN | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-payment');
    }

    public function attachments(): array
    {
        return [];
    }
}
