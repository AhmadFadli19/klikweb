<?php

$provider = env('WEBSITE_BUILDER_PROVIDER', 'gemini');

return [
    'self_service_enabled' => (bool) env('WEBSITE_SELF_SERVICE_ENABLED', false),
    'provider' => $provider,
    'key' => $provider === 'sumopod' ? env('SUMOPOD_API_KEY') : env('GEMINI_API_KEY'),
    'model' => env('WEBSITE_BUILDER_MODEL', $provider === 'sumopod' ? 'gemini/gemini-3.8-flash' : 'gemini-4-carbon'),
    'import_model' => env('WEBSITE_BUILDER_IMPORT_MODEL'),
    'endpoint' => env('WEBSITE_BUILDER_ENDPOINT', $provider === 'sumopod' ? 'https://ai.sumopod.com/v1/chat/completions' : 'https://generativelanguage.googleapis.com/v1beta/interactions'),
    'thinking_level' => env('WEBSITE_BUILDER_THINKING_LEVEL'),
    'connect_timeout' => (int) env('WEBSITE_BUILDER_CONNECT_TIMEOUT', 10),
    'timeout' => (int) env('WEBSITE_BUILDER_TIMEOUT', 60),
    'max_tokens' => (int) env('WEBSITE_BUILDER_MAX_TOKENS', 2048),
];
