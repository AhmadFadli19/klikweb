<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublishedWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['website-builder.publication_path' => storage_path('framework/testing/sites-'.Str::uuid())]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory(config('website-builder.publication_path'));
        parent::tearDown();
    }

    private function payload(): array
    {
        return ['name' => 'Usaha Contoh', 'type' => 'product', 'description' => 'Kue rumahan.', 'audience' => '', 'goal' => 'order', 'whatsapp' => '081200000000', 'items' => [['id' => 'item-1', 'name' => 'Kue', 'price' => null, 'description' => '']], 'po' => ['enabled' => false, 'deadline' => '', 'fulfillment' => '', 'method' => ''], 'area' => '', 'hours' => '', 'links' => [], 'theme' => 'dark', 'preset' => 'warm', 'copy' => ['hero' => ['headline' => 'Usaha Contoh', 'description' => 'Kue rumahan.'], 'about' => ['text' => '']]];
    }

    public function test_publish_public_view_update_and_revoke_require_owner_capability(): void
    {
        $created = $this->postJson('/api/published-sites', $this->payload())->assertOk()->json();
        $this->get('/s/'.$created['id'])->assertOk()->assertSee('Usaha Contoh')->assertDontSee($created['edit_token'])->assertSee('allow-scripts allow-popups allow-popups-to-escape-sandbox', false);
        $this->withSession([])->deleteJson('/api/published-sites/'.$created['id'], ['edit_token' => str_repeat('a', 64)])->assertForbidden();
        $updated = $this->payload();
        $updated['copy']['hero']['headline'] = 'Judul baru';
        $updated['site_id'] = $created['id'];
        $updated['edit_token'] = $created['edit_token'];
        $this->postJson('/api/published-sites', $updated)->assertOk()->assertJsonPath('id', $created['id']);
        $this->get('/s/'.$created['id'])->assertOk()->assertSee('Judul baru');
        $this->deleteJson('/api/published-sites/'.$created['id'], ['edit_token' => $created['edit_token']])->assertOk();
        $this->get('/s/'.$created['id'])->assertNotFound();
    }

    public function test_publish_rejects_arbitrary_code_and_invalid_contact(): void
    {
        $payload = $this->payload();
        $payload['copy']['hero']['headline'] = '<script>alert(1)</script>';
        $this->postJson('/api/published-sites', $payload)->assertUnprocessable();
        $payload = $this->payload();
        $payload['whatsapp'] = 'not-a-number';
        $this->postJson('/api/published-sites', $payload)->assertUnprocessable();
        $this->get('/s/not-a-site')->assertNotFound();
    }

    public function test_a_basic_website_can_be_published_without_inventing_contact_or_products(): void
    {
        $payload = $this->payload();
        $payload['whatsapp'] = '';
        $payload['items'] = [];
        $site = $this->postJson('/api/published-sites', $payload)->assertOk()->json();
        $this->get('/s/'.$site['id'])->assertOk()->assertSee('Usaha Contoh')->assertDontSee('wa.me');
        $this->deleteJson('/api/published-sites/'.$site['id'], ['edit_token' => $site['edit_token']])->assertOk();
    }

    public function test_help_is_product_scoped_and_does_not_call_a_general_model(): void
    {
        Http::preventStrayRequests();
        $this->postJson('/api/chat', ['message' => 'Siapa presiden Amerika?'])->assertOk()->assertSee('seputar KlikWeb');
        $this->postJson('/api/chat', ['message' => 'Berapa harga bitcoin?'])->assertOk()->assertDontSee('disesuaikan');
        $answer = $this->postJson('/api/chat', ['message' => 'Bagaimana hosting gratis KlikWeb?'])->assertOk()->json('reply');
        $this->assertStringContainsString('klikweb.blog/s/kode-unik', $answer);
        $this->postJson('/api/chat', ['message' => '<script>alert(1)</script>'])->assertOk()->assertDontSee('<script>', false);
    }
}
