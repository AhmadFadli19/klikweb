<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SumopodBuilderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'website-builder.provider' => 'sumopod',
            'website-builder.key' => 'test-sumopod-secret',
            'website-builder.endpoint' => 'https://ai.sumopod.com/v1/chat/completions',
            'website-builder.model' => 'gemini/gemini-3.8-flash',
            'website-builder.import_model' => 'gemini/gemini-3.5-flash-lite',
        ]);
        Http::preventStrayRequests();
    }

    private function brief(): array
    {
        return ['name' => 'Dapur Uji', 'type' => 'product', 'description' => 'Risol sayur berdasarkan pesanan.', 'audience' => '', 'goal' => 'order', 'whatsapp' => '081200000000', 'items' => [['id' => 'item-risol', 'name' => 'Risol', 'price' => 5000, 'description' => 'Isian sayur.']], 'po' => ['enabled' => false, 'deadline' => '', 'fulfillment' => '', 'method' => ''], 'area' => '', 'hours' => '', 'links' => [], 'preset' => 'warm', 'theme' => 'dark'];
    }

    private function copy(): array
    {
        return ['schema_version' => 1, 'hero' => ['headline' => 'Risol untuk sore Anda.', 'description' => 'Risol sayur berdasarkan pesanan.'], 'about' => ['text' => ''], 'items' => [['id' => 'item-risol', 'description' => 'Isian sayur.']]];
    }

    private function response(array $data, string $finish = 'stop'): array
    {
        return ['choices' => [['finish_reason' => $finish, 'message' => ['role' => 'assistant', 'content' => json_encode($data)]]]];
    }

    public function test_flash_uses_sumopod_bearer_and_json_schema_without_exposing_private_facts(): void
    {
        Http::fake(['ai.sumopod.com/*' => Http::response($this->response($this->copy()))]);
        $this->postJson('/api/website-drafts', $this->brief())->assertOk()->assertJsonPath('source', 'ai');
        Http::assertSent(fn ($r) => $r->hasHeader('Authorization', 'Bearer test-sumopod-secret') && $r['model'] === 'gemini/gemini-3.8-flash' && $r['response_format']['type'] === 'json_schema' && $r['response_format']['json_schema']['strict'] === true && ! str_contains($r['messages'][1]['content'], '081200000000') && ! str_contains($r['messages'][1]['content'], '5000'));
        Http::assertSentCount(1);
    }

    public function test_markdown_uses_flash_lite_and_sends_the_complete_document(): void
    {
        $document = "# PRD Sinar Uji\nPembukuan Rp150.000\nAKHIR-DOKUMEN";
        $data = ['name' => 'Sinar Uji', 'description' => 'Pembukuan bulanan.', 'audience' => '', 'type' => 'service', 'goal' => 'consult', 'whatsapp' => '', 'area' => '', 'hours' => '', 'preset' => 'clean', 'theme' => 'dark', 'items' => [['name' => 'Pembukuan', 'price' => 150000, 'description' => 'Pencatatan bulanan.']], 'links' => [], 'po' => ['enabled' => false, 'deadline' => '', 'fulfillment' => '', 'method' => '']];
        Http::fake(['ai.sumopod.com/*' => Http::response($this->response($data))]);
        $this->postJson('/api/website-briefs/import', ['document' => $document])->assertOk()->assertJsonPath('brief.items.0.price', 150000);
        Http::assertSent(fn ($r) => $r['model'] === 'gemini/gemini-3.5-flash-lite' && json_decode($r['messages'][1]['content'], true)['document'] === $document && $r['max_tokens'] === 4096);
    }

    public function test_invalid_endpoint_cannot_receive_the_key(): void
    {
        config(['website-builder.endpoint' => 'https://example.com/v1/chat/completions']);
        $this->postJson('/api/website-drafts', $this->brief())->assertStatus(503);
        Http::assertNothingSent();
    }

    public function test_unused_or_unsupported_po_dates_do_not_block_business_import(): void
    {
        $data = $this->brief();
        $data['whatsapp'] = '';
        unset($data['items'][0]['id']);
        foreach ([false, true] as $enabled) {
            $data['po'] = ['enabled' => $enabled, 'deadline' => '2030-01-01', 'fulfillment' => '2030-01-02', 'method' => ''];
            Http::fake(['ai.sumopod.com/*' => Http::response($this->response($data))]);
            $this->postJson('/api/website-briefs/import', ['document' => 'Dapur Uji menjual Risol Rp5.000.'])
                ->assertOk()->assertJsonPath('brief.name', 'Dapur Uji')
                ->assertJsonPath('brief.po.enabled', false)->assertJsonPath('brief.po.deadline', '');
        }
    }

    public function test_explicit_source_dates_for_active_preorders_are_preserved(): void
    {
        $data = $this->brief();
        $data['whatsapp'] = '';
        unset($data['items'][0]['id']);
        $data['po'] = ['enabled' => true, 'deadline' => '2026-12-10', 'fulfillment' => '2026-12-12', 'method' => 'Ambil sendiri'];
        Http::fake(['ai.sumopod.com/*' => Http::response($this->response($data))]);
        $this->postJson('/api/website-briefs/import', ['document' => 'Dapur Uji menjual Risol Rp5.000. Pre-order sampai 2026-12-10, ambil 2026-12-12.'])
            ->assertOk()->assertJsonPath('brief.po.enabled', true)->assertJsonPath('brief.po.deadline', '2026-12-10');
    }

    public function test_truncated_responses_are_rejected_without_model_fallback(): void
    {
        Http::fake(['*' => Http::response($this->response($this->copy(), 'length'))]);
        $this->postJson('/api/website-drafts', $this->brief())->assertStatus(502)->assertJsonMissing(['source' => 'ai']);
        Http::assertSentCount(1);
    }

    public function test_provider_errors_are_not_forwarded_with_credentials(): void
    {
        Http::fake(['*' => Http::response(['error' => ['message' => 'Invalid key test-sumopod-secret']], 401)]);
        $this->postJson('/api/website-drafts', $this->brief())->assertStatus(502)->assertDontSee('test-sumopod-secret');
    }

    public function test_key_does_not_appear_in_the_builder_html(): void
    {
        $this->get('/buat-website')->assertOk()->assertDontSee('test-sumopod-secret')->assertDontSee('gemini/gemini-3.8-flash');
    }
}
