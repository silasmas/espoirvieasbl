<?php

namespace Tests\Feature;

use App\Mail\ContactMessageAdminNotification;
use App\Mail\ContactMessageReceivedEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Une soumission valide n'envoie qu'une notification interne (pas d'accusé visiteur).
     */
    public function test_contact_form_sends_only_admin_notification_by_default(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Silas Test',
            'email' => 'visitor@example.com',
            'subject' => 'Test formulaire',
            'message' => 'Message de test sécurisé.',
            'form_started_at' => time() - 30,
            'website_url' => '',
        ];

        $response = $this->postJson(route('contact.store'), $payload);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseCount('contact_messages', 1);

        Mail::assertSent(ContactMessageAdminNotification::class, 1);
        Mail::assertNotSent(ContactMessageReceivedEmail::class);
    }

    /**
     * Les adresses jetables sont refusées.
     */
    public function test_disposable_email_is_rejected(): void
    {
        Mail::fake();

        $response = $this->postJson(route('contact.store'), [
            'name' => 'Bot',
            'email' => 'spam@yopmail.com',
            'subject' => 'Promo',
            'message' => 'Message spam.',
            'form_started_at' => time() - 30,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    /**
     * Le honeypot renvoie un succès silencieux sans enregistrement ni e-mail.
     */
    public function test_honeypot_returns_silent_success(): void
    {
        Mail::fake();

        $response = $this->postJson(route('contact.store'), [
            'name' => 'Bot',
            'email' => 'bot@example.com',
            'subject' => 'Spam',
            'message' => 'Spam',
            'form_started_at' => time() - 30,
            'website_url' => 'http://spam.test',
        ]);

        $response->assertOk()->assertJson(['success' => true]);
        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }
}