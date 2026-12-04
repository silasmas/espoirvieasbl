{{-- Champs anti-robots : honeypot, horodatage, Turnstile optionnel --}}
<input type="hidden" name="form_started_at" value="{{ time() }}">
<div style="position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;" aria-hidden="true">
    <label for="contact-website-url">Ne pas remplir</label>
    <input type="text" name="{{ config('contact.honeypot_field', 'website_url') }}" id="contact-website-url" value="" tabindex="-1" autocomplete="off">
    <input type="text" name="fax_number" value="" tabindex="-1" autocomplete="off">
</div>
@if(config('contact.turnstile_site_key'))
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
    <div class="col-12 text-center" style="margin: 16px 0;">
        <div class="cf-turnstile" data-sitekey="{{ config('contact.turnstile_site_key') }}"></div>
    </div>
@endif