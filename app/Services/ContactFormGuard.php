<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Détection de soumissions automatisées (honeypot, délai, contenu spam).
 */
class ContactFormGuard
{
    /**
     * @return array{allowed: bool, silent: bool, reason: ?string}
     */
    public function inspect(Request $request): array
    {
        $honeypotField = config('contact.honeypot_field', 'website_url');
        if ($request->filled($honeypotField)) {
            Log::warning('Contact form honeypot triggered', [
                'ip' => $request->ip(),
                'email' => $request->input('email'),
            ]);

            return ['allowed' => false, 'silent' => true, 'reason' => 'honeypot'];
        }

        $startedAt = (int) $request->input('form_started_at', 0);
        $minSeconds = (int) config('contact.min_submit_seconds', 3);
        $maxAge = (int) config('contact.max_form_age_seconds', 7200);
        $now = time();

        if ($startedAt > 0) {
            $elapsed = $now - $startedAt;
            if ($elapsed < $minSeconds) {
                return ['allowed' => false, 'silent' => false, 'reason' => 'too_fast'];
            }
            if ($elapsed > $maxAge) {
                return ['allowed' => false, 'silent' => false, 'reason' => 'expired'];
            }
        }

        $message = (string) $request->input('message', '');
        $linkCount = preg_match_all('/https?:\/\//i', $message);
        if ($linkCount >= 5) {
            return ['allowed' => false, 'silent' => false, 'reason' => 'spam_links'];
        }

        return ['allowed' => true, 'silent' => false, 'reason' => null];
    }
}