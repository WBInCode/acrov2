<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $senderName;
    public string $messageSubject;
    public string $bodyPreview;
    public string $actionUrl;

    public function __construct(string $senderName, string $subject, string $bodyPreview, string $actionUrl)
    {
        $this->senderName = $senderName;
        $this->messageSubject = $subject ?: '(bez tematu)';
        $this->bodyPreview = mb_substr($bodyPreview, 0, 200);
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nowa wiadomość od ' . $this->senderName . ' | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-message');
    }

    public function attachments(): array
    {
        return [];
    }
}
