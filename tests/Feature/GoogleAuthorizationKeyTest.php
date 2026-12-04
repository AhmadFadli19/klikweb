<?php

namespace Tests\Feature;

use App\Services\WebsiteBuilder\GenerationException;
use App\Services\WebsiteBuilder\StructuredDocumentClient;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAuthorizationKeyTest extends TestCase
{
    public function test_google_authorization_keys_are_not_rejected_by_their_prefix(): void
    {
        config(['website-builder.provider' => 'gemini', 'website-builder.key' => 'AQ.test-only-authorization-key', 'website-builder.endpoint' => 'https://generativelanguage.googleapis.com/v1beta/interactions', 'website-builder.model' => 'gemini-4-carbon', 'website-builder.thinking_level' => 'low']);
        Http::preventStrayRequests();
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['status' => 'completed', 'steps' => [['type' => 'model_output', 'content' => [['type' => 'text', 'text' => '{"ok":true}']]]]])]);
        $client = app(StructuredDocumentClient::class);
        $this->assertTrue($client->available());
        $this->assertSame(['ok' => true], $client->request(['example' => 'fictitious'], 'Return JSON only.', ['type' => 'object', 'properties' => ['ok' => ['type' => 'boolean']], 'required' => ['ok'], 'additionalProperties' => false]));
        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'AQ.test-only-authorization-key') && $request['model'] === 'gemini-4-carbon' && $request['generation_config']['thinking_level'] === 'low' && $request['store'] === false);
    }

    public function test_zero_google_quota_does_not_trigger_hidden_fallback_requests(): void
    {
        config(['website-builder.provider' => 'gemini', 'website-builder.key' => 'AQ.test-only-authorization-key', 'website-builder.endpoint' => 'https://generativelanguage.googleapis.com/v1beta/interactions', 'website-builder.model' => 'gemini-4-carbon']);
        Http::preventStrayRequests();
        Http::fake(['*' => Http::response(['error' => ['status' => 'RESOURCE_EXHAUSTED', 'message' => 'Quota 0']], 429)]);
        try {
            app(StructuredDocumentClient::class)->request(['example' => 'fictitious'], 'Return JSON.', ['type' => 'object']);
            $this->fail('Quota error accepted');
        } catch (GenerationException $e) {
            $this->assertSame(503, $e->status);
        }
        Http::assertSentCount(1);
    }
}
