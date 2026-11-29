<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public string $body,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('noreply@alekseipoponin.com', 'No Reply'),
            replyTo: [new Address($this->senderEmail, $this->senderName)],
            subject: 'Website contact: '.$this->senderName,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact');
    }
}
