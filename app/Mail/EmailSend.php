<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class EmailSend extends Mailable
{
    use Queueable, SerializesModels;

    public $emailSubject;  // ✅ Renommé
    public $emailMessage;  // ✅ Renommé

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $message)
    {
        $this->emailSubject = $subject;
        $this->emailMessage = $message;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('paypaypaypal31@gmail.com', 'RaviT'),
            subject: $this->emailSubject,  // ✅ Utilisez la nouvelle propriété
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails/email-general',
            with: [
                'subject' => $this->emailSubject,  // ✅ Utilisez la nouvelle propriété
                'emailMessage' => $this->emailMessage,  // ✅ Utilisez la nouvelle propriété
            ],
        );
    }

    public function headers(): Headers
    {
        return new Headers(
            messageId: 'custom-message-id@example.com',
            references: ['previous-message@example.com'],
            text: [
                'X-Custom-Header' => 'Custom Value',
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}