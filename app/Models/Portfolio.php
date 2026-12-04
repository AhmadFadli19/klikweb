<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'client_name',
        'short_description',
        'description',
        'image',
        'gallery',
        'url',
        'technologies',
        'is_featured',
        'order',
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'order' => 'integer',
    ];

    public function getProjectLabelAttribute(): ?string
    {
        return match (parse_url($this->url ?? '', PHP_URL_HOST)) {
            'contohbeska.vercel.app' => 'Demo website',
            'amplawfirm.vercel.app' => 'Contoh implementasi',
            'foundlyupnvj.vercel.app' => 'Proyek akademik',
            default => null,
        };
    }

    /**
     * Get cover image URL with fallback to public asset
     */
    public function getImageUrlAttribute(): string
    {
        return $this->resolveImageUrl($this->image);
    }

    /**
     * Get array of all resolved gallery image URLs for slider
     */
    public function getGalleryUrlsAttribute(): array
    {
        $urls = [];

        // Always include main cover image first if present
        if (! empty($this->image)) {
            $urls[] = $this->getImageUrlAttribute();
        }

        if (is_array($this->gallery) && count($this->gallery) > 0) {
            foreach ($this->gallery as $img) {
                $resolved = $this->resolveImageUrl($img);
                if (! in_array($resolved, $urls)) {
                    $urls[] = $resolved;
                }
            }
        }

        // Fallback to default image if empty
        if (count($urls) === 0) {
            $urls[] = asset('images/portfolio-preview-unavailable.svg');
        }

        return $urls;
    }

    /**
     * Helper to resolve individual image path to asset URL
     */
    protected function resolveImageUrl(?string $imagePath): string
    {
        if (empty($imagePath)) {
            return asset('images/portfolio-preview-unavailable.svg');
        }

        if (Str::startsWith($imagePath, ['http://', 'https://'])) {
            return $imagePath;
        }

        if (Str::startsWith($imagePath, 'images/')) {
            return is_file(public_path($imagePath)) ? asset($imagePath) : asset('images/portfolio-preview-unavailable.svg');
        }

        if (file_exists(public_path('uploads/portfolios/'.basename($imagePath)))) {
            return asset('uploads/portfolios/'.basename($imagePath));
        }

        if (file_exists(public_path('storage/'.ltrim($imagePath, '/')))) {
            return asset('storage/'.ltrim($imagePath, '/'));
        }

        return is_file(public_path($imagePath)) ? asset($imagePath) : asset('images/portfolio-preview-unavailable.svg');
    }
}
