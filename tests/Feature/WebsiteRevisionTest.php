<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WebsiteRevisionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['website-builder.provider' => 'sumopod', 'website-builder.key' => 'test-key', 'website-builder.endpoint' => 'https://ai.sumopod.com/v1/chat/completions', 'website-builder.model' => 'gemini/gemini-3.8-flash']);
        Http::preventStrayRequests();
    }

    private function current(): array
    {
        return ['name' => 'Studio Uji', 'type' => 'service', 'description' => 'Jasa desain untuk usaha.', 'audience' => '', 'goal' => 'consult', 'whatsapp' => '', 'items' => [['id' => 'logo', 'name' => 'Desain Logo', 'price' => 450000, 'description' => 'Satu konsep logo.'], ['id' => 'menu', 'name' => 'Desain Menu', 'price' => 250000, 'description' => 'Dua halaman.']], 'po' => ['enabled' => false, 'deadline' => '', 'fulfillment' => '', 'method' => ''], 'area' => 'Bandung', 'hours' => '', 'links' => [], 'theme' => 'light', 'preset' => 'clean', 'copy' => ['hero' => ['headline' => 'Desain untuk usahamu.', 'description' => 'Jasa desain.'], 'about' => ['text' => '']]];
    }

    private function fake(array $edits, string $reply = 'Sudah aku sesuaikan.'): void
    {
        Http::fake(['ai.sumopod.com/*' => Http::response(['choices' => [['finish_reason' => 'stop', 'message' => ['content' => json_encode(['reply' => $reply, 'edits' => $edits])]]]])]);
    }

    public function test_contextual_revision_changes_only_requested_fields(): void
    {
        $this->fake([['field' => 'item_price', 'item_id' => 'logo', 'value' => '', 'price' => 500000], ['field' => 'headline', 'item_id' => '', 'value' => 'Desain yang lebih personal.', 'price' => null]]);
        $this->postJson('/api/website-revisions', ['message' => 'Harga Desain Logo jadi 500 ribu dan buat judul lebih personal.', 'current' => $this->current(), 'history' => [['role' => 'user', 'text' => 'Buat website Studio Uji.']]])
            ->assertOk()->assertJsonPath('brief.name', 'Studio Uji')->assertJsonPath('brief.items.0.price', 500000)
            ->assertJsonPath('brief.items.1.price', 250000)->assertJsonPath('brief.items.0.id', 'logo')
            ->assertJsonPath('copy.hero.headline', 'Desain yang lebih personal.')->assertJsonPath('brief.theme', 'light');
        Http::assertSent(fn ($request) => str_contains($request['messages'][1]['content'], 'recent_conversation') && str_contains($request['messages'][1]['content'], 'Studio Uji'));
        Http::assertSentCount(1);
    }

    public function test_questions_can_be_answered_without_rebuilding_the_website(): void
    {
        $this->fake([], 'Kamu bisa merevisi judul, teks, produk, harga, dan tema.');
        $this->postJson('/api/website-revisions', ['message' => 'Apa yang bisa diubah?', 'current' => $this->current()])
            ->assertOk()->assertJsonPath('changes', [])->assertJsonPath('brief.items.0.price', 450000)->assertJsonPath('copy.hero.headline', 'Desain untuk usahamu.');
    }

    public function test_unsourced_price_and_unknown_product_are_rejected_without_returning_changes(): void
    {
        $this->fake([['field' => 'item_price', 'item_id' => 'logo', 'value' => '', 'price' => 999999]]);
        $this->postJson('/api/website-revisions', ['message' => 'Buat judul lebih singkat.', 'current' => $this->current()])->assertStatus(502)->assertJsonMissingPath('brief');
        $this->fake([['field' => 'remove_item', 'item_id' => 'unknown', 'value' => '', 'price' => null]]);
        $this->postJson('/api/website-revisions', ['message' => 'Hapus Desain Logo.', 'current' => $this->current()])->assertStatus(502)->assertJsonMissingPath('brief');
    }

    public function test_publication_capability_is_never_forwarded_to_the_model(): void
    {
        $current = $this->current();
        $current['edit_token'] = str_repeat('a', 64);
        $current['media'] = ['hero' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='];
        $this->fake([]);
        $this->postJson('/api/website-revisions', ['message' => 'Jelaskan websitenya.', 'current' => $current])->assertOk()->assertJsonMissingPath('brief.edit_token');
        Http::assertSent(fn ($request) => ! str_contains($request['messages'][1]['content'], str_repeat('a', 64)) && ! str_contains($request['messages'][1]['content'], 'test-key'));
        Http::assertSent(fn ($request) => ! str_contains($request['messages'][1]['content'], 'data:image'));
    }
}
