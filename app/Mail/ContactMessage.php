<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessage extends Mailable
{
    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $topic,
        public string $body,
        public string $pageLocale,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->senderEmail, $this->senderName)],
            subject: '[SnapInsta.fun] '.ucfirst($this->topic).' – '.$this->senderName,
        );
    }

    public function content(): Content
    {
        return new Content(text: 'emails.contact');
    }
}
