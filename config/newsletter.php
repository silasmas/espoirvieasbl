<?php

/**
 * Paramètres de la newsletter (site public).
 */
return [

    /*
    | Email de bienvenue : désactivé par défaut pour éviter les rebonds
    | vers des adresses non vérifiées soumises par des robots.
    */
    'send_welcome_email' => env('NEWSLETTER_SEND_WELCOME', false),

    'rate_limit_per_hour' => (int) env('NEWSLETTER_RATE_LIMIT_PER_HOUR', 5),

];