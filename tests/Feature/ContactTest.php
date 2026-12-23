<?php

namespace Tests\Feature;

use App\Mail\ContactReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    private array $payload = [
        'name' => 'Maria',
        'email' => 'maria@example.com',
        'message' => 'Olá, gostei do seu portfólio.',
        'consent' => true,
    ];

    public function test_home_page_renders_portfolio_data(): void
    {
        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertSee(config('portfolio.name'))
            ->assertSee(config('portfolio.summary'))
            ->assertSee('<html lang="pt-BR">', false)
            ->assertSee('Visitar site')
            ->assertSee('application/ld+json', false)
            ->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_legal_and_seo_pages_respond(): void
    {
        foreach (['/politica-de-privacidade', '/politica-de-cookies', '/termos-de-uso', '/sitemap.xml', '/robots.txt', '/llms.txt'] as $url) {
            $this->withoutVite()->get($url)->assertOk();
        }
    }

    public function test_message_is_saved_and_email_is_queued(): void
    {
        Mail::fake();

        $this->postJson('/contato', $this->payload)->assertCreated();

        $this->assertDatabaseHas('contact_messages', ['email' => 'maria@example.com']);
        Mail::assertQueued(ContactReceived::class, fn ($mail) => $mail->hasTo(config('portfolio.email')));
    }

    public function test_invalid_data_is_rejected(): void
    {
        $this->postJson('/contato', ['email' => 'x', 'message' => 'oi'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'message', 'consent']);
    }

    public function test_honeypot_silently_discards_spam(): void
    {
        Mail::fake();

        $this->postJson('/contato', [...$this->payload, 'website' => 'http://spam.test'])->assertCreated();

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingQueued();
    }

    public function test_message_is_only_emailed_when_storage_is_disabled(): void
    {
        config(['contact.store' => false]);
        Mail::fake();

        $this->postJson('/contato', $this->payload)->assertCreated();

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertQueued(ContactReceived::class);
    }

    public function test_english_version_is_translated(): void
    {
        $this->withoutVite()->get('/en')
            ->assertOk()
            ->assertSee('<html lang="en">', false)
            ->assertSee('Full Stack Developer')
            ->assertSee('Built at CentrionWeb')
            ->assertSee('https://www.ecotransfer.ind.br/', false)
            ->assertDontSee('Visitar site');

        foreach (['/en/privacy-policy', '/en/cookie-policy', '/en/terms-of-use'] as $url) {
            $this->withoutVite()->get($url)->assertOk();
        }

        $this->postJson('/en/contact', [])
            ->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'Please fill in this field.');
    }

    public function test_contact_is_rate_limited(): void
    {
        Mail::fake();

        foreach (range(1, 5) as $attempt) {
            $this->postJson('/contato', $this->payload)->assertCreated();
        }

        $this->postJson('/contato', $this->payload)->assertTooManyRequests();
    }
}
