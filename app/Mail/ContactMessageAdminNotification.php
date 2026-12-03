<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Notification interne : nouveau message via le formulaire de contact.
 */
class ContactMessageAdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactMessage $contactMessage
    ) {}

  /**
   * Enveloppe du message (expéditeur, sujet).
   */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Espoir Vie] Nouveau message : '.$this->contactMessage->subject,
        );
    }

    /**
     * Contenu HTML du message.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-message-admin',
        );
    }
}