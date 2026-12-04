<?php

namespace App\Services\WebsiteBuilder;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PublishedSites
{
    private function path(string $id): string
    {
        abort_unless(preg_match('/^[0-9a-hjkmnp-tv-z]{26}$/D', $id), 404);

        return config('website-builder.publication_path', storage_path('app/klikweb-sites')).'/'.$id.'.json';
    }

    public function read(string $id): array
    {
        $path = $this->path($id);
        abort_unless(File::isFile($path), 404);

        return File::json($path);
    }

    public function authorizeEdit(string $id, string $token): void
    {
        $site = $this->read($id);
        abort_unless(hash_equals($site['token_hash'], hash('sha256', $token)), 403);
    }

    public function publish(array $brief, array $copy, ?string $id, ?string $token): array
    {
        if ($id) {
            $this->authorizeEdit($id, $token ?? '');
        }
        $id ??= strtolower((string) Str::ulid());
        $token ??= bin2hex(random_bytes(32));
        $path = $this->path($id);
        File::ensureDirectoryExists(dirname($path), 0700);
        File::replace($path, json_encode(['brief' => $brief, 'copy' => $copy, 'token_hash' => hash('sha256', $token), 'updated_at' => now()->toIso8601String()], JSON_THROW_ON_ERROR), 0600);

        return ['id' => $id, 'edit_token' => $token, 'url' => route('published.show', $id)];
    }

    public function remove(string $id, string $token): void
    {
        $this->authorizeEdit($id, $token);
        File::delete($this->path($id));
    }
}
