<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ScheduleChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $type; // 'new' or 'cancelled'
    public string $groupName;
    public string $classTypeName;
    public string $dateLabel;
    public string $timeLabel;
    public int $sessionCount;
    public string $actionUrl;

    public function __construct(
        string $type,
        string $groupName,
        string $classTypeName,
        string $dateLabel,
        string $timeLabel,
        int $sessionCount,
        string $actionUrl
    ) {
        $this->type = $type;
        $this->groupName = $groupName;
        $this->classTypeName = $classTypeName;
        $this->dateLabel = $dateLabel;
        $this->timeLabel = $timeLabel;
        $this->sessionCount = $sessionCount;
        $this->actionUrl = $actionUrl;
    }

    public function envelope(): Envelope
    {
        $label = $this->type === 'new' ? 'Nowe zajęcia' : 'Odwołane zajęcia';
        return new Envelope(
            subject: $label . ': ' . $this->groupName . ' | Acroclinic',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.schedule-changed');
    }

    public function attachments(): array
    {
        return [];
    }
}
