<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

/**
 * Vérifie un jeton Cloudflare Turnstile côté serveur.
 */
class TurnstileResponse implements ValidationRule
{
    /**
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secret = config('contact.turnstile_secret_key');
        if (empty($secret)) {
            return;
        }

        if (! is_string($value) || $value === '') {
            $fail('Veuillez confirmer que vous n\'êtes pas un robot.');

            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secret,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);
        } catch (\Throwable) {
            $fail('La vérification anti-robot a échoué. Réessayez dans un instant.');

            return;
        }

        if (! $response->successful() || ! $response->json('success')) {
            $fail('La vérification anti-robot a échoué. Réessayez.');
        }
    }
}