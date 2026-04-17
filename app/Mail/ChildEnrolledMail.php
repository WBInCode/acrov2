<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ChildEnrolledMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $childName;
    public string $groupName;
    public string $classTypeName;
    public string $actionUrl;

    public function __construct(string $childName, string $groupName, string $classTypeName, string $actionUrl)
    {
        $this->childName = $childName;
        $this->groupName = $groupName;
        $this->classTypeName = $classTypeName;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->childName . ' zapisano do grupy | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.child-enrolled');
    }

    public function attachments(): array
    {
        return [];
    }
}
