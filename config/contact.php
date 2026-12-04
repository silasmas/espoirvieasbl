<?php

/**
 * Paramètres du formulaire de contact et des envois associés.
 */
return [

    /*
    |--------------------------------------------------------------------------
    | Notification interne par e-mail (désactivée par défaut : consulter Filament)
    |--------------------------------------------------------------------------
    */
    /*
    |--------------------------------------------------------------------------
    | Contact WhatsApp (remplace le formulaire sur le site public)
    |--------------------------------------------------------------------------
    */
    'whatsapp_number' => env('CONTACT_WHATSAPP_NUMBER', '243998364544'),

    'whatsapp_display' => env('CONTACT_WHATSAPP_DISPLAY', '+243 998 364 544'),

    'send_admin_notification' => env('CONTACT_SEND_ADMIN_NOTIFICATION', false),

    'notify_address' => env('CONTACT_NOTIFY_EMAIL', env('MAIL_FROM_ADDRESS', 'info@espoirvieasbl.org')),

    /*
    |--------------------------------------------------------------------------
    | Accusé de réception au visiteur (désactivé par défaut tant que le
    | formulaire n'est pas entièrement sécurisé en production).
    |--------------------------------------------------------------------------
    */
    'send_auto_reply' => env('CONTACT_SEND_AUTO_REPLY', false),

    /*
    |--------------------------------------------------------------------------
    | Limitation des soumissions (par adresse IP)
    |--------------------------------------------------------------------------
    */
    'rate_limit_per_minute' => (int) env('CONTACT_RATE_LIMIT_PER_MINUTE', 2),
    'rate_limit_per_hour' => (int) env('CONTACT_RATE_LIMIT_PER_HOUR', 5),

    /*
    |--------------------------------------------------------------------------
    | Honeypot et délai minimum avant envoi (secondes)
    |--------------------------------------------------------------------------
    */
    'honeypot_field' => 'website_url',
    'min_submit_seconds' => (int) env('CONTACT_MIN_SUBMIT_SECONDS', 5),
    'max_form_age_seconds' => (int) env('CONTACT_MAX_FORM_AGE_SECONDS', 7200),

    /*
    |--------------------------------------------------------------------------
    | Cloudflare Turnstile (laisser vide pour désactiver)
    |--------------------------------------------------------------------------
    */
    'turnstile_site_key' => env('TURNSTILE_SITE_KEY'),
    'turnstile_secret_key' => env('TURNSTILE_SECRET_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Vérification DNS MX (désactiver en local si pas de résolveur)
    |--------------------------------------------------------------------------
    */
    'require_mx_record' => env('CONTACT_REQUIRE_MX', true),

    /*
    |--------------------------------------------------------------------------
    | Domaines jetables / interdits (suffixe de domaine, minuscules)
    |--------------------------------------------------------------------------
    */
    'blocked_domains' => [
        'mailinator.com',
        'guerrillamail.com',
        'guerrillamailblock.com',
        'sharklasers.com',
        'grr.la',
        'yopmail.com',
        'yopmail.fr',
        'yopmail.net',
        'tempmail.com',
        'temp-mail.org',
        '10minutemail.com',
        'trashmail.com',
        'getnada.com',
        'dispostable.com',
        'maildrop.cc',
        'fakeinbox.com',
        'throwaway.email',
        'mailnesia.com',
        'mintemail.com',
        'spamgourmet.com',
        'mytemp.email',
        'tempail.com',
        'emailondeck.com',
        'crazymailing.com',
        'mailcatch.com',
        'mohmal.com',
        'burnermail.io',
        'inboxkitten.com',
        'tmpmail.net',
        'tmpmail.org',
        'mail-temp.com',
        'guerrillamail.info',
        'guerrillamail.biz',
        'guerrillamail.de',
        'spam4.me',
        'mailinator.net',
        'mailinator2.com',
    ],

];