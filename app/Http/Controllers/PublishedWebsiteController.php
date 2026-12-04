<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublishWebsiteRequest;
use App\Services\WebsiteBuilder\DraftSchemaValidator;
use App\Services\WebsiteBuilder\PublishedSites;
use Illuminate\Http\Request;

class PublishedWebsiteController extends Controller
{
    public function store(PublishWebsiteRequest $request, PublishedSites $sites, DraftSchemaValidator $validator)
    {
        $brief = $request->safe()->except(['copy', 'site_id', 'edit_token']);
        foreach (['audience', 'area', 'hours', 'whatsapp'] as $field) {
            $brief[$field] = (string) ($brief[$field] ?? '');
        }
        $brief['theme'] ??= 'light';
        foreach (['accent', 'cta'] as $field) {
            if (array_key_exists($field, $brief)) {
                $brief[$field] = (string) $brief[$field];
            }
        }
        if (isset($brief['media'])) {
            foreach (['logo', 'hero', 'heroAlt'] as $field) {
                $brief['media'][$field] = (string) ($brief['media'][$field] ?? '');
            }
        }
        foreach ($brief['items'] as &$item) {
            $item['description'] = (string) ($item['description'] ?? '');
            $item['price'] = isset($item['price']) ? (int) $item['price'] : null;
        }
        unset($item);
        foreach (['deadline', 'fulfillment', 'method'] as $field) {
            $brief['po'][$field] = (string) ($brief['po'][$field] ?? '');
        }
        $brief['po']['enabled'] = (bool) $brief['po']['enabled'];
        $copy = $request->validated('copy');
        $copy['about']['text'] = (string) ($copy['about']['text'] ?? '');
        $validated = $validator->validate($copy + ['schema_version' => 1, 'items' => array_map(fn ($item) => ['id' => $item['id'], 'description' => $item['description']], $brief['items'])], array_column($brief['items'], 'id'));
        $result = $sites->publish($brief, ['hero' => $validated['hero'], 'about' => $validated['about']], $request->validated('site_id'), $request->validated('edit_token'));

        return response()->json($result)->header('Cache-Control', 'no-store');
    }

    public function show(string $id, PublishedSites $sites)
    {
        $site = $sites->read($id);

        return response()->view('published', ['site' => ['brief' => $site['brief'], 'copy' => $site['copy']]])
            ->header('Cache-Control', 'no-store')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function destroy(Request $request, string $id, PublishedSites $sites)
    {
        $input = $request->validate(['edit_token' => ['required', 'string', 'size:64']]);
        $sites->remove($id, $input['edit_token']);

        return response()->json(['message' => 'Publikasi dibatalkan. Tautan tidak lagi menampilkan website.'])->header('Cache-Control', 'no-store');
    }
}
