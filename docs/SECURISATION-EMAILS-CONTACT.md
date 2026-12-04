# Sécurisation de l’envoi d’e-mails (formulaire de contact)

Date : 3 décembre 2025  
Application : **espoirvieasbl** (Laravel 12) — site public **espoirvie.org**

## 1. Diagnostic

| Élément | Détail |
|--------|--------|
| **Source des envois** | `POST /nous-contacter` → `HomeController::storeContactMessage()` |
| **Vues** | `resources/views/pages/contact.blade.php`, `event-detail.blade.php` (même route) |
| **JS** | `public/assets/js/async-forms.js` (soumission AJAX) |
| **Cause principale des rebonds** | Après chaque soumission, l’application envoyait **`ContactMessageReceivedEmail`** à l’adresse saisie dans le formulaire. Les robots injectent des adresses Gmail/iCloud inexistantes → **NDR** vers la boîte SMTP expéditrice (`ir-masimango@silasmas.com` observé en production). |
| **Stockage** | Table `contact_messages` (Filament : Messages de contact) — **aucune donnée supprimée** par cette intervention. |

## 2. Modifications apportées (dépôt Git)

1. **Accusé de réception visiteur désactivé par défaut** : `CONTACT_SEND_AUTO_REPLY=false`.
2. **Aucun e-mail sortant par défaut** (`CONTACT_SEND_ADMIN_NOTIFICATION=false`, `CONTACT_SEND_AUTO_REPLY=false`) — messages consultés dans **Filament → Messages de contact**.
3. **Validation stricte** : `StrictEmailAddress` + service `EmailAddressValidator` (format, domaines jetables, MX optionnel).
4. **Anti-robots** : honeypot, délai minimum de soumission, limite de liens, **Cloudflare Turnstile** optionnel (`TURNSTILE_*`).
5. **Rate limiting** : 3/min et 10/h par IP (contact), 5/h (newsletter).
6. **Newsletter** : e-mail de bienvenue désactivé par défaut (`NEWSLETTER_SEND_WELCOME=false`) + même validation e-mail.

Fichiers clés : `config/contact.php`, `app/Services/*`, `app/Rules/*`, `resources/views/parties/contact-form-guards.blade.php`.

## 3. Configuration production recommandée (.env)

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=...
MAIL_PASSWORD=...
MAIL_FROM_ADDRESS=info@espoirvieasbl.org
MAIL_FROM_NAME="Espoir Vie ASBL"
MAIL_EHLO_DOMAIN=espoirvieasbl.org

CONTACT_NOTIFY_EMAIL=info@espoirvieasbl.org
CONTACT_SEND_AUTO_REPLY=false
CONTACT_REQUIRE_MX=true

TURNSTILE_SITE_KEY=...
TURNSTILE_SECRET_KEY=...
```

**Important** : l’adresse `MAIL_FROM_ADDRESS` doit appartenir à un domaine dont le **SPF** autorise Hostinger (`include:_spf.mail.hostinger.com`).

Réactiver `CONTACT_SEND_AUTO_REPLY=true` **uniquement après** Turnstile actif, surveillance des logs et tests avec une vraie adresse.

## 4. Vérifications DNS (audit du 03/12/2025)

| Domaine | Résultat |
|---------|----------|
| **silasmas.com** | SPF présent : `v=spf1 include:_spf.mail.hostinger.com ~all` |
| **espoirvie.org** | Zone Hostinger (parking) — pas d’enregistrement SPF/DKIM exploitable côté messagerie du site à cette date |
| **espoirvieasbl.org** | Requête TXT timeout depuis l’environnement de test — **à revérifier dans hPanel / DNS Hostinger** |

Actions recommandées (sans modification automatique) :

1. Aligner **MAIL_FROM** sur une boîte du domaine réellement utilisé (ex. `@espoirvieasbl.org` ou domaine d’envoi validé).
2. Vérifier **DKIM** activé dans Hostinger → E-mail → authentification.
3. Publier **SPF** sur le domaine d’envoi si absent.
4. Configurer **DMARC** (`_dmarc`) en `p=none` puis `quarantine` après stabilisation.

## 5. Déploiement

1. **Sauvegarder** fichiers + base sur Hostinger (hPanel) avant déploiement.
2. **GitHub → Hostinger** : dépôt `silasmas/espoirvieasbl`, branche `main`, domaine `espoirvie.org` (auto-deploy activé le 03/12/2025).
3. Conserver le fichier **`.htaccess` à la racine** du dépôt (redirection vers `public/`) — obligatoire après chaque `git pull`.
4. Mettre à jour `.env` production (hPanel → Fichiers, sans committer) :

```env
CONTACT_SEND_AUTO_REPLY=false
CONTACT_NOTIFY_EMAIL=info@espoirvieasbl.org
NEWSLETTER_SEND_WELCOME=false
```

5. Après déploiement : `php artisan config:clear` (cron/SSH hPanel si disponible).
6. Tester : une soumission légitime → **1 seul** e-mail vers `CONTACT_NOTIFY_EMAIL`, **0** accusé visiteur.

## 6. Analyse des soumissions suspectes (SQL)

```sql
SELECT id, email, subject, ip_address, created_at
FROM contact_messages
ORDER BY created_at DESC
LIMIT 100;
```

Rechercher des motifs : sujets en anglais aléatoire, e-mails jetables, IPs répétées.

## 7. Tests automatisés

```bash
php artisan test --filter=ContactFormSecurityTest
```

## 8. Prochaines étapes

- [ ] Créer des clés Turnstile et les renseigner en production.
- [ ] Vérifier DKIM/SPF du domaine d’envoi dans hPanel.
- [ ] Tester en production avec une adresse personnelle réelle.
- [ ] Surveiller 48 h la boîte expéditrice (plus de NDR massifs).
- [ ] Réactiver l’accusé automatique si souhaité, après validation complète.