<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDocumentMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $documentTitle;
    public string $actionUrl;

    public function __construct(string $documentTitle, string $actionUrl)
    {
        $this->documentTitle = $documentTitle;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nowy dokument: ' . $this->documentTitle . ' | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-document');
    }

    public function attachments(): array
    {
        return [];
    }
}
