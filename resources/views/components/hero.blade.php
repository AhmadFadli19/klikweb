@props(['settings' => null, 'portfolios' => null])
@php
    $heroTitle = ($settings['hero_title'] ?? null) ?:  'Website yang sesuai dengan usaha Anda.';
    $heroDescription = ($settings['hero_description'] ?? null) ?:  'Mulai dari draft yang Anda susun sendiri, atau bangun bersama tim KlikWeb untuk kebutuhan yang lebih khusus.';
    $featured = $portfolios?->first(fn($p) => str_contains($p->url ?? '', 'contohbeska.vercel.app')) ?? $portfolios?->first();
@endphp
<section class="kw-hero" id="home">
    <div class="kw-container kw-hero-grid">
        <div class="kw-hero-copy"><p class="eyebrow-blue">KLIKWEB / WEBSITE UNTUK USAHA ANDA</p><h1>{{ $heroTitle }}</h1><p class="kw-hero-description">{{ $heroDescription }}</p><div class="kw-hero-actions"><a class="kw-button" href="{{ route('home') }}#contact">Hubungi Kami <span aria-hidden="true">↗</span></a><a class="kw-button secondary" href="#portfolio">Lihat Karya Kami</a></div><p class="kw-hero-note">Ceritakan kebutuhanmu, lalu tim KlikWeb bantu memilih langkah berikutnya.</p><div class="kw-hero-caption"><span aria-hidden="true">01 —</span><p>Dua cara mulai.<br><strong>Satu tujuan: website yang pas untuk usaha Anda.</strong></p></div></div>
        <div class="kw-hero-showcase">
            <div class="kw-showcase-tabs" role="group" aria-label="Pilih karya untuk dilihat">
                @foreach(['Beskabean', 'AMP Law Firm', 'Foundly'] as $name)
                    <button type="button" @click="select({{ $loop->index }})" :aria-pressed="active === {{ $loop->index }}" :class="{ 'is-active': active === {{ $loop->index }} }">{{ $name }}</button>
                @endforeach
            </div>
            <div class="kw-hero-work"><div class="kw-work-browser"><span aria-hidden="true">● ● ●</span><span x-text="current.title">{{ $featured?->title }}</span><span aria-hidden="true">↗</span></div>
                <button type="button" @click="open(active)" class="kw-work-preview" aria-label="Perbesar pratinjau karya pilihan"><img :src="current.image" src="{{ $featured?->image_url }}" :alt="'Pratinjau ' + current.title" width="960" height="667" fetchpriority="high"><span class="kw-preview-hint">Perbesar pratinjau ↗</span></button>
                <div class="kw-work-caption"><div><span class="eyebrow-blue" x-text="current.label">KARYA PILIHAN</span><strong x-text="current.title">{{ $featured?->title }}</strong></div><a :href="current.url" target="_blank" rel="noopener noreferrer" aria-label="Buka website karya pilihan">↗</a></div>
            </div>
            <p class="kw-showcase-note">Pilih karya, lihat detailnya, lalu coba website aslinya.</p>
        </div>
    </div>
    <div class="kw-container kw-hero-bottom"><span>Dirancang sesuai konteks usaha.</span><span>Informasi yang jelas.</span><span>Jalur kontak yang mudah ditemukan.</span></div>
</section>
