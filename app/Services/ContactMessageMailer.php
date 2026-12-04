<?php

namespace App\Services;

use App\Mail\ContactMessageAdminNotification;
use App\Mail\ContactMessageReceivedEmail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Envoie les e-mails liés à un message de contact (désactivés par défaut).
 */
class ContactMessageMailer
{
    public function __construct(
        protected EmailAddressValidator $emailValidator
    ) {}

    /**
     * Envoie les notifications uniquement si explicitement activées dans la configuration.
     */
    public function send(ContactMessage $contactMessage): void
    {
        $sendAdmin = (bool) config('contact.send_admin_notification', false);
        $sendAutoReply = (bool) config('contact.send_auto_reply', false);

        if (! $sendAdmin && ! $sendAutoReply) {
            return;
        }

        if ($sendAdmin) {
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
        }

        if (! $sendAutoReply) {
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