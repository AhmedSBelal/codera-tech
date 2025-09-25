<?php

namespace App\Mail;

use App\Models\CustomEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use App\Models\CustomEmailRecipient;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Mail\Mailables\Attachment;

class CustomEmailMailable extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public CustomEmail $customEmail,
        public ?CustomEmailRecipient $recipient = null,
        public bool $isCopy = false
    ) {
        // Properties are automatically assigned via constructor promotion
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->customEmail->subject;

        if ($this->isCopy) {
            $subject = '[COPY] ' . $subject;
        }

        return new Envelope(
            subject: $subject,
            from: $this->customEmail->sender->email,
            replyTo: $this->customEmail->sender->email,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.custom-email',
            with: [
                'emailContent' => $this->customEmail->body,
                'senderName' => $this->customEmail->sender->name,
                'recipientName' => $this->recipient?->name ?? ($this->isCopy ? $this->customEmail->sender->name : 'Valued Customer'),
                'isCopy' => $this->isCopy
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        $attachments = [];

        if ($this->customEmail->attachments && !empty($this->customEmail->attachments)) {
            foreach ($this->customEmail->attachments as $attachmentFile) {
                $fullPath = Storage::disk('private')->path($attachmentFile['path']);
                if (file_exists($fullPath)) {
                    $attachments[] = Attachment::fromPath($fullPath)
                        ->as($attachmentFile['name'])
                        ->withMime($attachmentFile['mime']);
                }
            }
        }

        return $attachments;
    }
}
