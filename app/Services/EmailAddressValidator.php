<?php

namespace App\Services;

/**
 * Validation stricte des adresses e-mail pour les formulaires publics.
 */
class EmailAddressValidator
{
    /**
     * Normalise une adresse (minuscules, sans espaces).
     */
    public function normalize(string $email): string
    {
        return strtolower(trim($email));
    }

    /**
     * Vérifie le format, le domaine, les listes bloquées et optionnellement le MX.
     *
     * @return array{valid: bool, reason: ?string}
     */
    public function validate(string $email, bool $checkMx = true): array
    {
        $email = $this->normalize($email);

        if ($email === '' || strlen($email) > 255) {
            return ['valid' => false, 'reason' => 'format'];
        }

        if (! $this->isValidFormat($email)) {
            return ['valid' => false, 'reason' => 'format'];
        }

        if ($this->isBlockedDomain($email)) {
            return ['valid' => false, 'reason' => 'disposable'];
        }

        if ($checkMx && config('contact.require_mx_record', true)) {
            if (! $this->hasMxRecord($email)) {
                return ['valid' => false, 'reason' => 'mx'];
            }
        }

        return ['valid' => true, 'reason' => null];
    }

    /**
     * Indique si l'adresse peut recevoir un e-mail sortant de l'application.
     */
    public function isSafeForOutbound(string $email): bool
    {
        return $this->validate($email, true)['valid'];
    }

    /**
     * Valide le format RFC de base et rejette les motifs manifestement faux.
     */
    public function isValidFormat(string $email): bool
    {
        if (preg_match('/\.\.|\.@|@\./', $email)) {
            return false;
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $parts = explode('@', $email, 2);
        if (count($parts) !== 2) {
            return false;
        }

        [$local, $domain] = $parts;

        if ($local === '' || $domain === '' || strlen($local) > 64) {
            return false;
        }

        if (preg_match('/^(test|example|invalid|localhost)$/i', $domain)) {
            return false;
        }

        if (! preg_match('/\.[a-z]{2,}$/i', $domain)) {
            return false;
        }

        return true;
    }

    /**
     * Domaine jetable ou explicitement bloqué.
     */
    public function isBlockedDomain(string $email): bool
    {
        $domain = $this->extractDomain($email);
        if ($domain === null) {
            return true;
        }

        $blocked = config('contact.blocked_domains', []);

        foreach ($blocked as $blockedDomain) {
            $blockedDomain = strtolower($blockedDomain);
            if ($domain === $blockedDomain || str_ends_with($domain, '.'.$blockedDomain)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Vérifie l'existence d'un enregistrement MX ou A pour le domaine.
     */
    public function hasMxRecord(string $email): bool
    {
        $domain = $this->extractDomain($email);
        if ($domain === null) {
            return false;
        }

        if (function_exists('checkdnsrr')) {
            if (@checkdnsrr($domain, 'MX')) {
                return true;
            }

            return @checkdnsrr($domain, 'A');
        }

        return true;
    }

    /**
     * Extrait le domaine d'une adresse normalisée.
     */
    protected function extractDomain(string $email): ?string
    {
        $email = $this->normalize($email);
        $at = strrpos($email, '@');
        if ($at === false) {
            return null;
        }

        return substr($email, $at + 1);
    }
}