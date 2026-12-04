@props(['portfolios' => null])
@php
    $items = $portfolios ?? \App\Models\Portfolio::where('is_featured', true)->orderBy('order')->get();
    $total = \App\Models\Portfolio::count();
@endphp
<section id="portfolio" class="kw-section"><div class="kw-container">
    <div class="kw-section-heading"><div><p class="eyebrow-blue">01 / PORTOFOLIO</p><h2>Berbeda usaha.<br>Berbeda ceritanya.</h2></div><div><p>Contoh implementasi dengan karakter dan kebutuhan yang berbeda. Jelajahi tampilan serta konteks setiap proyek.</p><a class="kw-inline-link" href="{{ route('portfolio.index') }}">Semua portofolio ({{ $total }}) <span aria-hidden="true">↗</span></a></div></div>
    <div class="kw-project-grid">@forelse($items->take(3) as $item)
        <article class="kw-project"><button type="button" class="kw-project-image" @click="open({{ $loop->index }})" aria-label="Perbesar pratinjau {{ $item->title }}"><img src="{{ $item->image_url }}" alt="Pratinjau {{ $item->title }}" width="640" height="444" loading="lazy" decoding="async"><span class="kw-preview-hint">Lihat pratinjau ↗</span></button><div class="kw-project-meta"><span>{{ $item->category }}</span>@if($item->project_label)<span>{{ $item->project_label }}</span>@endif</div><h3>{{ $item->title }}</h3><p>{{ $item->short_description }}</p><div class="kw-project-actions"><button type="button" @click="open({{ $loop->index }})" class="kw-inline-link">Lihat pratinjau <span aria-hidden="true">↗</span></button>@if($item->exists)<a href="{{ route('portfolio.show', $item->slug) }}" class="kw-inline-link">Detail proyek</a>@endif</div></article>
    @empty <p>Portofolio sedang disiapkan. Hubungi kami untuk mendiskusikan contoh yang sesuai kebutuhan Anda.</p> @endforelse</div>
    <p class="kw-project-note">Karya di atas menunjukkan contoh implementasi KlikWeb dan bukan keluaran fitur Buat Website.</p>
</div></section>
