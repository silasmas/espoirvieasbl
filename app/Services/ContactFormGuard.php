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
        $extraHoneypots = ['fax_number'];
        foreach (array_merge([$honeypotField], $extraHoneypots) as $trap) {
            if ($request->filled($trap)) {
                Log::warning('Contact form honeypot triggered', [
                    'field' => $trap,
                    'ip' => $request->ip(),
                    'email' => $request->input('email'),
                ]);

                return ['allowed' => false, 'silent' => true, 'reason' => 'honeypot'];
            }
        }

        $startedAt = (int) $request->input('form_started_at', 0);
        $minSeconds = (int) config('contact.min_submit_seconds', 5);
        $maxAge = (int) config('contact.max_form_age_seconds', 7200);
        $now = time();

        if ($startedAt <= 0) {
            return ['allowed' => false, 'silent' => true, 'reason' => 'missing_timestamp'];
        }

        $elapsed = $now - $startedAt;
        if ($elapsed < $minSeconds) {
            return ['allowed' => false, 'silent' => false, 'reason' => 'too_fast'];
        }
        if ($elapsed > $maxAge) {
            return ['allowed' => false, 'silent' => false, 'reason' => 'expired'];
        }

        foreach (['name', 'subject'] as $field) {
            $value = (string) $request->input($field, '');
            if (preg_match('/https?:\/\/|@.+\\./i', $value)) {
                return ['allowed' => false, 'silent' => true, 'reason' => 'spam_field'];
            }
        }

        $message = (string) $request->input('message', '');
        $linkCount = preg_match_all('/https?:\/\//i', $message);
        if ($linkCount >= 3) {
            return ['allowed' => false, 'silent' => false, 'reason' => 'spam_links'];
        }

        if (strlen($message) >= 80 && $this->looksLikeGibberish($message)) {
            return ['allowed' => false, 'silent' => true, 'reason' => 'gibberish'];
        }

        return ['allowed' => true, 'silent' => false, 'reason' => null];
    }

    /**
     * Détecte les messages très peu lisibles (soumissions automatiques).
     */
    protected function looksLikeGibberish(string $message): bool
    {
        $letters = preg_replace('/[^a-zA-ZÀ-ÿ]/u', '', $message);
        if ($letters === '') {
            return true;
        }

        $vowels = preg_match_all('/[aeiouyàâäéèêëïîôùûü]/iu', $letters);

        return ($vowels / max(1, strlen($letters))) < 0.08;
    }
}