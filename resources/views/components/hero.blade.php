@props(['settings' => null, 'portfolios' => null])
@php
    $heroTitle = 'Website yang menjelaskan usaha Anda dengan jelas.';
    $heroDescription = 'Tampilkan layanan, karya, dan cara menghubungi bisnis Anda dalam satu tempat. Ceritakan kebutuhannya; kami bantu merancang dan membangunnya.';
    $featured = $portfolios?->first(fn($p) => str_contains($p->url ?? '', 'contohbeska.vercel.app')) ?? $portfolios?->first();
@endphp
<section class="kw-hero" id="home">
    <div class="kw-container kw-hero-grid">
        <div class="kw-hero-copy"><p class="eyebrow-blue">KLIKWEB / JASA PEMBUATAN WEBSITE</p><h1>{{ $heroTitle }}</h1><p class="kw-hero-description">{{ $heroDescription }}</p><div class="kw-hero-actions"><a class="kw-button" href="{{ route('home') }}#contact">Ceritakan kebutuhan Anda <span aria-hidden="true">↗</span></a><a class="kw-button secondary" href="#portfolio">Lihat portofolio</a></div></div>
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
            <p class="kw-showcase-note">Klik gambar untuk melihat proyek lebih dekat.</p>
        </div>
    </div>
</section>
