<?php

namespace App\Rules;

use App\Services\EmailAddressValidator;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Règle de validation e-mail stricte (format, domaines jetables, MX).
 */
class StrictEmailAddress implements ValidationRule
{
    public function __construct(
        protected bool $checkMx = true
    ) {}

    /**
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('Veuillez fournir une adresse email valide.');

            return;
        }

        $validator = app(EmailAddressValidator::class);
        $result = $validator->validate($value, $this->checkMx);

        if ($result['valid']) {
            return;
        }

        $message = match ($result['reason']) {
            'disposable' => 'Les adresses e-mail temporaires ne sont pas acceptées.',
            'mx' => 'Le domaine de cette adresse e-mail ne semble pas recevoir de messages.',
            default => 'Veuillez fournir une adresse email valide.',
        };

        $fail($message);
    }
}