<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\User;
use App\Services\WebsiteBuilder\DraftSchemaValidator;
use Database\Seeders\ShowcaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class WebsiteBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['website-builder.provider' => 'gemini', 'website-builder.endpoint' => 'https://generativelanguage.googleapis.com/v1beta/interactions', 'website-builder.model' => 'gemini-4-hydrogen', 'website-builder.import_model' => null, 'website-builder.key' => 'test-key']);
        Http::preventStrayRequests();
    }

    private function brief(): array
    {
        return ['name' => 'Dapur Contoh', 'type' => 'product', 'description' => 'Risol sayur berdasarkan pesanan.', 'audience' => '', 'goal' => 'order', 'whatsapp' => '081200000000', 'items' => [
            ['id' => 'item-1', 'name' => 'Risol', 'price' => 5000, 'description' => 'Isian sayur.'],
            ['id' => 'item-2', 'name' => 'Pastel', 'price' => null, 'description' => ''],
        ], 'po' => ['enabled' => false, 'deadline' => '', 'fulfillment' => '', 'method' => ''], 'area' => '', 'hours' => '', 'links' => [], 'preset' => 'warm'];
    }

    private function copy(): array
    {
        return ['schema_version' => 1, 'hero' => ['headline' => 'Risol untuk sore Anda.', 'description' => 'Risol sayur berdasarkan pesanan.'], 'about' => ['text' => ''], 'items' => [['id' => 'item-2', 'description' => ''], ['id' => 'item-1', 'description' => 'Risol dengan isian sayur.']]];
    }

    public function test_builder_page_and_original_routes_are_available(): void
    {
        $this->get('/buat-website')->assertOk()->assertSee('Unduh HTML')->assertSee('sandbox="allow-scripts"', false)->assertDontSee('test-key');
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk();
        $this->get('/portfolios')->assertOk();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/buat-website');
    }

    public function test_valid_ai_copy_is_returned_and_critical_facts_are_not_in_the_prompt(): void
    {
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['output_text' => json_encode($this->copy())])]);
        $this->postJson('/api/website-drafts', $this->brief())->assertOk()->assertJsonPath('source', 'ai')->assertJsonPath('copy.items.0.id', 'item-2');
        Http::assertSent(fn ($r) => $r->hasHeader('x-goog-api-key', 'test-key') && $r['store'] === false && ! str_contains($r['input'], '081200000000') && ! str_contains($r['input'], '5000') && ! str_contains($r['input'], 'price') && isset($r['response_format']['schema']));
    }

    public function test_rest_model_output_steps_are_supported(): void
    {
        Http::fake(['*' => Http::response(['steps' => [['type' => 'model_output', 'content' => [['type' => 'text', 'text' => json_encode($this->copy())]]]]])]);
        $this->postJson('/api/website-drafts', $this->brief())->assertOk();
    }

    public function test_service_brief_and_phone_formats(): void
    {
        Http::fake(['*' => Http::response(['output_text' => json_encode($this->copy())])]);
        foreach (['081200000000', '+62 812-0000-0000', '6281200000000'] as $phone) {
            $brief = $this->brief();
            $brief['type'] = 'service';
            $brief['goal'] = 'consult';
            $brief['preset'] = 'clean';
            $brief['whatsapp'] = $phone;
            $this->postJson('/api/website-drafts', $brief)->assertOk();
        }
    }

    public function test_missing_po_information_is_rejected_before_ai(): void
    {
        $brief = $this->brief();
        $brief['po']['enabled'] = true;
        $this->postJson('/api/website-drafts', $brief)->assertUnprocessable()->assertJsonValidationErrors(['po.deadline', 'po.fulfillment', 'po.method']);
        Http::assertNothingSent();
    }

    public function test_prices_phone_and_links_are_validated(): void
    {
        $brief = $this->brief();
        $brief['items'][0]['price'] = 1.5;
        $brief['whatsapp'] = '08<script>12000000';
        $brief['links'] = [['label' => 'Link', 'url' => 'javascript:alert(1)']];
        $this->postJson('/api/website-drafts', $brief)->assertUnprocessable()->assertJsonValidationErrors(['items.0.price', 'whatsapp', 'links.0.url']);
        Http::assertNothingSent();
    }

    public function test_duplicate_input_ids_and_too_many_items_are_rejected(): void
    {
        $brief = $this->brief();
        $brief['items'][1]['id'] = 'item-1';
        $this->postJson('/api/website-drafts', $brief)->assertUnprocessable()->assertJsonValidationErrors(['items.0.id']);
        $brief['items'] = array_fill(0, 9, $brief['items'][0]);
        $this->postJson('/api/website-drafts', $brief)->assertUnprocessable()->assertJsonValidationErrors(['items']);
    }

    public function test_output_rejects_extra_fields_html_unknown_ids_and_duplicates(): void
    {
        $invalid = [];
        $copy = $this->copy();
        $copy['price'] = 1;
        $invalid[] = $copy;
        $copy = $this->copy();
        $copy['hero']['whatsapp'] = '62811111111';
        $invalid[] = $copy;
        $copy = $this->copy();
        $copy['hero']['headline'] = '<script>alert(1)</script>';
        $invalid[] = $copy;
        $copy = $this->copy();
        $copy['items'][0]['id'] = 'unknown';
        $invalid[] = $copy;
        $copy = $this->copy();
        $copy['items'][0]['id'] = 'item-1';
        $invalid[] = $copy;
        $copy = $this->copy();
        $copy['hero']['headline'] = str_repeat('a', 91);
        $invalid[] = $copy;
        foreach ($invalid as $data) {
            try {
                app(DraftSchemaValidator::class)->validate($data, ['item-1', 'item-2']);
                $this->fail('Invalid copy accepted');
            } catch (ValidationException $e) {
                $this->assertNotEmpty($e->errors());
            }
        }
    }

    public function test_invalid_ai_response_is_safe_and_does_not_expose_payload(): void
    {
        Http::fake(['*' => Http::response(['output_text' => '<script>SECRET-BAD-OUTPUT</script>'])]);
        $this->postJson('/api/website-drafts', $this->brief())->assertStatus(502)->assertDontSee('SECRET-BAD-OUTPUT')->assertJsonStructure(['message']);
    }

    public function test_missing_key_does_not_fake_ai_success(): void
    {
        config(['website-builder.key' => '']);
        $this->postJson('/api/website-drafts', $this->brief())->assertStatus(503)->assertJsonMissing(['source' => 'ai']);
        $this->get('/buat-website')->assertOk()->assertSee('AI belum aktif di server ini');
        Http::assertNothingSent();
    }

    public function test_provider_errors_and_timeout_are_safe(): void
    {
        Http::fake(['*' => Http::sequence()->push(['error' => 'SECRET-FAILURE'], 429)->push(['error' => 'SECRET-FAILURE'], 500)]);
        foreach ([429 => 503, 500 => 502] as $provider => $expected) {
            $this->postJson('/api/website-drafts', $this->brief())->assertStatus($expected)->assertDontSee('SECRET-FAILURE');
        }
    }

    public function test_provider_timeout_is_safe(): void
    {
        Http::fake(fn () => throw new ConnectionException('SECRET-TIMEOUT'));
        $this->postJson('/api/website-drafts', $this->brief())->assertStatus(504)->assertDontSee('SECRET-TIMEOUT');
    }

    public function test_minute_rate_limit_blocks_the_fourth_attempt(): void
    {
        config(['website-builder.key' => '']);
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/website-drafts', $this->brief())->assertStatus(503);
        }
        $this->postJson('/api/website-drafts', $this->brief())->assertTooManyRequests()->assertHeader('Retry-After')->assertJsonStructure(['retry_after']);
    }

    public function test_hour_rate_limit_is_separate_from_minute_limit(): void
    {
        config(['website-builder.key' => '']);
        for ($i = 0; $i < 20; $i++) {
            if ($i > 0 && $i % 3 === 0) {
                $this->travel(61)->seconds();
            }
            $this->postJson('/api/website-drafts', $this->brief())->assertStatus(503);
        }
        $this->travel(61)->seconds();
        $this->postJson('/api/website-drafts', $this->brief())->assertTooManyRequests();
    }

    public function test_csrf_is_required_on_builder_endpoint(): void
    {
        $this->app->instance('env', 'local');
        $this->postJson('/api/website-drafts', $this->brief())->assertStatus(419);
    }

    public function test_large_payload_is_rejected_without_provider_call(): void
    {
        $brief = $this->brief();
        $brief['description'] = str_repeat('a', 33000);
        $this->postJson('/api/website-drafts', $brief)->assertStatus(413);
        Http::assertNothingSent();
    }

    public function test_showcase_seeder_is_repeatable_and_preserves_existing_work(): void
    {
        $old = Portfolio::create(['title' => 'Karya Lama', 'slug' => 'karya-lama', 'url' => 'https://example.com', 'is_featured' => true]);
        $existing = Portfolio::create(['title' => 'Beska', 'slug' => 'beska-lama', 'url' => 'https://contohbeska.vercel.app', 'image' => 'images/existing.jpg']);
        $this->seed(ShowcaseSeeder::class);
        $this->seed(ShowcaseSeeder::class);
        $this->assertDatabaseCount('portfolios', 4);
        $this->assertStringContainsString('portfolio-preview-unavailable.svg', $existing->fresh()->image_url);
        $this->assertDatabaseHas('portfolios', ['id' => $old->id, 'title' => 'Karya Lama']);
        $this->assertDatabaseHas('portfolios', ['id' => $existing->id, 'slug' => 'beska-lama', 'image' => 'images/existing.jpg']);
        $this->get('/portfolio/beska-lama')->assertOk()->assertSee('Demo website')->assertSee('Lihat Website');
    }

    public function test_content_command_previews_and_can_restore(): void
    {
        $this->artisan('klikweb:refresh-content')->assertSuccessful();
        $this->assertDatabaseCount('portfolios', 0);
        $priorFiles = glob(storage_path('app/klikweb-backups/content-*.json'));
        $this->artisan('klikweb:refresh-content', ['--apply' => true])->assertSuccessful();
        $this->assertDatabaseCount('portfolios', 3);
        $backup = array_values(array_diff(glob(storage_path('app/klikweb-backups/content-*.json')), $priorFiles))[0];
        $this->artisan('klikweb:refresh-content', ['--restore' => basename($backup)])->assertSuccessful();
        $this->assertDatabaseCount('portfolios', 0);
        $this->assertDatabaseCount('site_settings', 0);
        unlink($backup);
    }

    private function importedBrief(): array
    {
        return ['name' => 'Sinar Jaya', 'type' => 'service', 'description' => 'Pembukuan bulanan.', 'audience' => '', 'goal' => 'consult', 'whatsapp' => '', 'items' => [['name' => 'Pembukuan', 'price' => 150000, 'description' => 'Pencatatan bulanan.']], 'links' => [], 'po' => ['enabled' => false, 'deadline' => '', 'fulfillment' => '', 'method' => ''], 'area' => '', 'hours' => '', 'preset' => 'clean', 'theme' => 'dark'];
    }

    public function test_ai_document_import_reads_the_entire_text_and_returns_a_validated_brief(): void
    {
        $document = "# PRD Sinar Jaya\nPembukuan: Rp150.000\n".str_repeat('rincian usaha ', 1000)."\nAKHIR-DOKUMEN";
        Http::fake(['*' => Http::response(['output_text' => json_encode($this->importedBrief())])]);
        $this->postJson('/api/website-briefs/import', ['document' => $document])->assertOk()->assertJsonPath('brief.theme', 'dark')->assertJsonPath('brief.items.0.price', 150000);
        Http::assertSent(fn ($r) => str_contains($r['input'], 'AKHIR-DOKUMEN') && $r['store'] === false);
    }

    public function test_document_import_rejects_oversized_text_without_ai(): void
    {
        $this->postJson('/api/website-briefs/import', ['document' => str_repeat('a', 20001)])->assertUnprocessable();
        Http::assertNothingSent();
    }

    public function test_document_import_rejects_invented_prices(): void
    {
        Http::fake(['*' => Http::response(['output_text' => json_encode($this->importedBrief())])]);
        $this->postJson('/api/website-briefs/import', ['document' => '# Sinar Jaya Pembukuan tanpa harga'])->assertStatus(502);
    }

    public function test_document_import_preserves_csrf(): void
    {
        $this->app->instance('env', 'local');
        $this->postJson('/api/website-briefs/import', ['document' => '# Brief'])->assertStatus(419);
    }

    public function test_document_import_without_key_is_honest(): void
    {
        config(['website-builder.key' => '']);
        $this->postJson('/api/website-briefs/import', ['document' => '# Brief usaha'])->assertStatus(503)->assertJsonMissing(['source' => 'ai']);
        Http::assertNothingSent();
    }

    public function test_document_import_rejects_unknown_response_fields(): void
    {
        $brief = $this->importedBrief();
        $brief['html'] = '<script>bad</script>';
        Http::fake(['*' => Http::response(['output_text' => json_encode($brief)])]);
        $this->postJson('/api/website-briefs/import', ['document' => 'Sinar Jaya Pembukuan Rp150.000'])->assertStatus(502)->assertDontSee('<script>bad</script>', false);
    }

    public function test_generation_and_document_import_share_the_limit(): void
    {
        config(['website-builder.key' => '']);
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/website-drafts', $this->brief())->assertStatus(503);
        }
        $this->postJson('/api/website-briefs/import', ['document' => '# Brief usaha'])->assertTooManyRequests();
    }

    public function test_color_choice_is_validated_on_the_server(): void
    {
        $brief = $this->brief();
        $brief['theme'] = 'unsafe';
        $this->postJson('/api/website-drafts', $brief)->assertUnprocessable()->assertJsonValidationErrors(['theme']);
        Http::assertNothingSent();
    }

    public function test_existing_admin_pages_remain_accessible_to_an_admin(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $this->get('/admin')->assertOk();
        $this->get('/admin/portfolios')->assertOk();
        $this->get('/admin/settings')->assertOk();
    }

    public function test_a_session_cannot_evade_minute_limit_by_changing_ip(): void
    {
        config(['website-builder.key' => '']);
        $this->withSession(['builder-test' => true]);
        $this->withCookie(config('session.cookie'), session()->getId())->withCredentials();
        for ($i = 1; $i <= 3; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.'.$i])->postJson('/api/website-drafts', $this->brief())->assertStatus(503);
        }
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.4'])->postJson('/api/website-drafts', $this->brief())->assertTooManyRequests();
    }

    public function test_builder_endpoint_accepts_a_valid_csrf_token(): void
    {
        $this->app->instance('env', 'local');
        config(['website-builder.key' => '']);
        $this->withSession(['_token' => 'builder-csrf-test'])->postJson('/api/website-drafts', $this->brief(), ['X-CSRF-TOKEN' => 'builder-csrf-test'])->assertStatus(503);
        Http::assertNothingSent();
    }

    public function test_chatbot_prices_follow_consultation_policy(): void
    {
        config(['website-builder.key' => null]);
        $this->postJson('/api/chat', ['message' => 'Berapa harga paket website?'])->assertOk()->assertSee('disesuaikan')->assertDontSee('1.500.000');
        Http::assertNothingSent();
    }
}
