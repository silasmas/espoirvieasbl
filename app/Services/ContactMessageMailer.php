<?php

namespace App\Services;

use App\Mail\ContactMessageAdminNotification;
use App\Mail\ContactMessageReceivedEmail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Envoie les e-mails liés à un message de contact (interne uniquement par défaut).
 */
class ContactMessageMailer
{
    public function __construct(
        protected EmailAddressValidator $emailValidator
    ) {}

    /**
     * Notifie l'équipe et, si activé, envoie l'accusé de réception au visiteur.
     */
    public function send(ContactMessage $contactMessage): void
    {
        $notifyTo = config('contact.notify_address');
        if (is_string($notifyTo) && filter_var($notifyTo, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($notifyTo)->send(new ContactMessageAdminNotification($contactMessage));
            } catch (\Throwable $e) {
                Log::error('Erreur notification admin contact : '.$e->getMessage(), [
                    'contact_message_id' => $contactMessage->id,
                ]);
            }
        }

        if (! config('contact.send_auto_reply', false)) {
            return;
        }

        if (! $this->emailValidator->isSafeForOutbound($contactMessage->email)) {
            Log::warning('Accusé de réception contact ignoré : e-mail non validé', [
                'contact_message_id' => $contactMessage->id,
                'email' => $contactMessage->email,
            ]);

            return;
        }

        try {
            Mail::to($contactMessage->email)->send(new ContactMessageReceivedEmail($contactMessage));
        } catch (\Throwable $e) {
            Log::error('Erreur accusé de réception contact : '.$e->getMessage(), [
                'contact_message_id' => $contactMessage->id,
            ]);
        }
    }
}