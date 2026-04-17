<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DocumentReviewedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $documentTitle;
    public string $status;
    public ?string $adminNote;
    public string $actionUrl;

    public function __construct(string $documentTitle, string $status, ?string $adminNote, string $actionUrl)
    {
        $this->documentTitle = $documentTitle;
        $this->status = $status;
        $this->adminNote = $adminNote;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        $label = $this->status === 'approved' ? 'zatwierdzony' : 'odrzucony';
        return new Envelope(
            subject: 'Dokument ' . $label . ': ' . $this->documentTitle . ' | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.document-reviewed');
    }

    public function attachments(): array
    {
        return [];
    }
}
