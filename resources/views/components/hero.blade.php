@props(['settings' => null, 'portfolios' => null])
@php
    $heroTitle = ($settings['hero_title'] ?? null) ?:  'Website yang sesuai dengan usaha Anda.';
    $heroDescription = ($settings['hero_description'] ?? null) ?:  'Mulai dari draft yang Anda susun sendiri, atau bangun bersama tim KlikWeb untuk kebutuhan yang lebih khusus.';
    $featured = $portfolios?->first(fn($p) => str_contains($p->url ?? '', 'contohbeska.vercel.app')) ?? $portfolios?->first();
@endphp
<section class="kw-hero" id="home">
    <div class="kw-container kw-hero-grid">
        <div class="kw-hero-copy"><p class="eyebrow-blue">KLIKWEB / WEBSITE UNTUK USAHA ANDA</p><h1>{{ $heroTitle }}</h1><p class="kw-hero-description">{{ $heroDescription }}</p><div class="kw-hero-actions"><a class="kw-button" href="{{ route('builder.index') }}">Coba Buat Website <span aria-hidden="true">↗</span></a><a class="kw-button secondary" href="#portfolio">Lihat Karya Kami</a></div><p class="kw-hero-note">Buat draft, sesuaikan isinya, lalu unduh HTML.</p><div class="kw-hero-caption"><span aria-hidden="true">01 —</span><p>Dua cara mulai.<br><strong>Satu tujuan: website yang pas untuk usaha Anda.</strong></p></div></div>
        <div class="kw-hero-work"><div class="kw-work-browser"><span aria-hidden="true">● ● ●</span><span>{{ $featured?->title ?? 'Karya KlikWeb' }}</span><span aria-hidden="true">↗</span></div><a href="{{ $featured ? route('portfolio.show', $featured->slug) : route('portfolio.index') }}" class="kw-work-preview"><img src="{{ $featured?->image_url ?? asset('images/portfolio-preview-unavailable.svg') }}" alt="{{ $featured ? 'Pratinjau '.$featured->title : 'Pratinjau karya belum tersedia' }}" width="960" height="667" fetchpriority="high"></a><div class="kw-work-caption"><div><span class="eyebrow-blue">KARYA PILIHAN</span><strong>{{ $featured?->title ?? 'Temukan karya KlikWeb' }}</strong></div><a href="#portfolio" aria-label="Lihat karya pilihan">↗</a></div></div>
    </div>
    <div class="kw-container kw-hero-bottom"><span>Dirancang sesuai konteks usaha.</span><span>Informasi yang jelas.</span><span>Jalur kontak yang mudah ditemukan.</span></div>
</section>
