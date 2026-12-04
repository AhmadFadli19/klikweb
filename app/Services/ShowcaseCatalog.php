<?php

namespace App\Services;

use App\Models\Portfolio;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ShowcaseCatalog
{
    /** Keep the supplied showcase visible even before a host syncs its content database. */
    public function forHomepage($portfolios): \Illuminate\Support\Collection
    {
        $all = Portfolio::all();
        $selected = collect($this->projects())->map(function ($project) use ($all) {
            $existing = $all->first(fn ($p) => rtrim($p->url ?? '', '/') === rtrim($project['url'], '/') || $p->slug === $project['slug']);

            return $existing ?? new Portfolio($project);
        });

        return $selected->concat($portfolios)->unique(fn ($p) => rtrim($p->url ?: $p->slug, '/'))->values();
    }

    public function projects(): array
    {
        return [
            ['title' => 'Beskabean — Website Café & Roastery', 'slug' => 'beskabean-cafe-roastery', 'url' => 'https://contohbeska.vercel.app/', 'category' => 'F&B / Website Bisnis', 'short_description' => 'Contoh website café dan roastery dengan navigasi menu, informasi cabang, produk biji kopi, serta akses ulasan Google.', 'description' => '<p>Demo website café dan roastery dengan karakter visual hangat. Proyek ini merupakan contoh kemampuan implementasi, bukan hasil fitur Buat Website dan bukan pernyataan hubungan klien resmi.</p>', 'image' => 'images/portfolio/beskabean.jpg', 'is_featured' => true, 'order' => -30],
            ['title' => 'Alfian Mahendra & Partners — Company Profile', 'slug' => 'alfian-mahendra-partners', 'url' => 'https://amplawfirm.vercel.app/', 'category' => 'Company Profile / Firma Hukum', 'short_description' => 'Contoh implementasi website firma hukum yang menyajikan profil, layanan, tim, dan akses kontak dalam identitas visual formal.', 'description' => '<p>Contoh implementasi company profile dengan struktur layanan dan identitas visual formal. Informasi dan statistik pada situs sumber bukan bukti pencapaian KlikWeb. Proyek ini bukan hasil fitur Buat Website.</p>', 'image' => 'images/portfolio/amp.jpg', 'is_featured' => true, 'order' => -20],
            ['title' => 'Foundly UPNVJ — Barang Hilang & Temuan', 'slug' => 'foundly-upnvj', 'url' => 'https://foundlyupnvj.vercel.app/', 'category' => 'Aplikasi Web / Proyek Akademik', 'short_description' => 'Proyek aplikasi web untuk pencarian, pelaporan, dan alur klaim barang hilang atau temuan di lingkungan kampus.', 'description' => '<p>Proyek akademik UAS OOP dengan alur pencarian, pelaporan, dan klaim barang. Bukan pernyataan bahwa aplikasi merupakan sistem resmi atau telah digunakan seluruh universitas. Proyek ini bukan hasil fitur Buat Website.</p>', 'image' => 'images/portfolio/foundly.jpg', 'is_featured' => true, 'order' => -10],
        ];
    }

    public function plan(): array
    {
        $all = Portfolio::all();
        $plan = [];
        foreach ($this->projects() as $project) {
            $matches = $all->filter(fn ($p) => rtrim($p->url ?? '', '/') === rtrim($project['url'], '/') || $p->slug === $project['slug'] || $p->title === $project['title']);
            if ($matches->count() > 1) {
                throw new RuntimeException('Ditemukan beberapa portofolio untuk '.$project['title'].'. Periksa duplikasi melalui admin terlebih dahulu.');
            }
            $existing = $matches->first();
            if ($existing) {
                // Preserve the public URL/slug of an existing portfolio detail page.
                $project['slug'] = $existing->slug;
                if (! empty($existing->image)) {
                    $project['image'] = $existing->image;
                }
            }
            $before = $existing ? array_intersect_key($existing->attributesToArray(), $project) : null;
            $plan[] = ['kind' => 'portfolio', 'identity' => ['slug' => $project['slug']], 'before' => $before, 'after' => $project];
        }

        return $plan;
    }

    public function sync(): void
    {
        DB::transaction(function () {
            foreach ($this->plan() as $change) {
                Portfolio::updateOrCreate($change['identity'], $change['after']);
            }
        });
    }
}
