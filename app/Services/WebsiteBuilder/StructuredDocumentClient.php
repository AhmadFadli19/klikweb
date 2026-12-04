<?php

namespace App\Services\WebsiteBuilder;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use JsonException;

class StructuredDocumentClient
{
    private const ENDPOINTS = [
        'gemini' => 'https://generativelanguage.googleapis.com/v1beta/interactions',
        'sumopod' => 'https://ai.sumopod.com/v1/chat/completions',
    ];

    public function available(): bool
    {
        $key = config('website-builder.key');

        // Google authorization keys may legitimately start with AQ.; validate them through the provider.
        return is_string($key) && trim($key) !== '';
    }

    public function request(array $content, string $instruction, array $schema, ?int $maxTokens = null, ?string $model = null): array
    {
        if (! $this->available()) {
            throw new GenerationException('Generasi AI belum aktif. Informasi Anda tetap ada. Anda dapat membuat draft template.', 503);
        }
        $endpoint = config('website-builder.endpoint');
        $provider = config('website-builder.provider', 'gemini');
        // Credentials can only go to the configured provider's fixed official endpoint.
        if (! isset(self::ENDPOINTS[$provider]) || $endpoint !== self::ENDPOINTS[$provider]) {
            throw new GenerationException('Konfigurasi generasi AI perlu diperiksa oleh tim KlikWeb.', 503);
        }
        $model = $model ?? config('website-builder.model');
        if (! is_string($model) || trim($model) === '' || strlen($model) > 120) {
            throw new GenerationException('Konfigurasi model AI perlu diperiksa oleh tim KlikWeb.', 503);
        }
        try {
            $input = json_encode($content, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $tokens = max(512, min(4096, $maxTokens ?? config('website-builder.max_tokens')));
            $request = Http::acceptJson()->connectTimeout(max(1, min(15, config('website-builder.connect_timeout', 10))))->timeout(max(1, min(60, config('website-builder.timeout', 60))))
                ->withOptions(['allow_redirects' => false]);
            if ($provider === 'sumopod') {
                $response = $request->withToken(config('website-builder.key'))->post($endpoint, [
                    'model' => $model,
                    'messages' => [
                        ['role' => 'system', 'content' => $instruction],
                        ['role' => 'user', 'content' => $input],
                    ],
                    'max_tokens' => $tokens,
                    'response_format' => ['type' => 'json_schema', 'json_schema' => [
                        'name' => 'klikweb_structured_response', 'strict' => true, 'schema' => $schema,
                    ]],
                ]);
            } else {
                $generation = ['max_output_tokens' => $tokens];
                $thinking = config('website-builder.thinking_level');
                if (in_array($thinking, ['low', 'medium', 'high'], true)) {
                    $generation['thinking_level'] = $thinking;
                }
                $response = $request->withHeaders([
                    'x-goog-api-key' => config('website-builder.key'),
                    'Api-Revision' => '2026-05-20',
                ])->post($endpoint, [
                    'model' => $model,
                    'store' => false,
                    'system_instruction' => $instruction,
                    'input' => $input,
                    'generation_config' => $generation,
                    'response_format' => ['type' => 'text', 'mime_type' => 'application/json', 'schema' => $schema],
                ]);
            }
            if (! $response->successful()) {
                throw new GenerationException($response->status() === 429
                    ? 'Layanan AI sedang mencapai batas pemakaian. Coba lagi nanti; informasi Anda tetap ada.'
                    : 'Layanan AI belum dapat membuat draft. Coba lagi; informasi Anda tetap ada.', $response->status() === 429 ? 503 : 502);
            }
            if (strlen($response->body()) > 100000) {
                throw new GenerationException('Hasil AI tidak sesuai format. Silakan coba lagi.');
            }
            $payload = $response->json();
            if (! is_array($payload)) {
                throw new GenerationException('Hasil AI tidak sesuai format. Silakan coba lagi.');
            }
            if ($provider === 'sumopod') {
                if ($response->json('choices.0.finish_reason') !== 'stop') {
                    throw new GenerationException('Hasil AI belum lengkap. Silakan coba lagi.');
                }
                $text = $response->json('choices.0.message.content');
                if (! is_string($text)) {
                    throw new GenerationException('Hasil AI tidak sesuai format. Silakan coba lagi.');
                }
            } else {
                if (($payload['status'] ?? 'completed') !== 'completed') {
                    throw new GenerationException('Hasil AI belum lengkap. Silakan coba lagi.');
                }
                $text = $payload['output_text'] ?? null;
                if (! is_string($text)) {
                    $text = '';
                    foreach (is_array($payload['steps'] ?? null) ? $payload['steps'] : [] as $step) {
                        if (is_array($step) && ($step['type'] ?? '') === 'model_output' && is_array($step['content'] ?? null)) {
                            foreach ($step['content'] as $part) {
                                if (is_array($part) && ($part['type'] ?? '') === 'text' && is_string($part['text'] ?? null)) {
                                    $text .= $part['text'];
                                }
                            }
                        }
                    }
                }
            }
            $data = json_decode($text, true, 16, JSON_THROW_ON_ERROR);
            if (! is_array($data)) {
                throw new GenerationException('Hasil AI tidak sesuai format. Silakan coba lagi.');
            }

            return $data;
        } catch (ConnectionException $e) {
            throw new GenerationException('Layanan AI tidak merespons tepat waktu. Coba lagi; informasi Anda tetap ada.', 504);
        } catch (JsonException $e) {
            throw new GenerationException('Hasil AI tidak sesuai format. Silakan coba lagi; draft sebelumnya tetap ada.');
        }
    }
}
