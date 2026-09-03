<x-layouts.app 
    :title="$portfolio->title . ' - Portofolio KlikWeb'" 
    :meta-description="Str::limit(strip_tags($portfolio->short_description ?? $portfolio->description ?? 'Portofolio pengembangan website profesional oleh KlikWeb.'), 160)" 
    :og-image="$portfolio->image_url"
    og-type="article">

    <x-slot name="head">
        <!-- JSON-LD Structured Data for High SEO -->
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "CreativeWork",
          "name": "{{ e($portfolio->title) }}",
          "headline": "{{ e($portfolio->title) }}",
          "description": "{{ e(strip_tags($portfolio->short_description ?? '')) }}",
          "image": "{{ $portfolio->image_url }}",
          "genre": "{{ e($portfolio->category) }}",
          "author": {
            "@@type": "Organization",
            "name": "KlikWeb Digital",
            "url": "https://klikweb.id"
          }
        }
        </script>
    </x-slot>

    <!-- Header / Hero Detail Section -->
    <section class="relative pt-32 pb-16 bg-gradient-to-b from-[#EFF6FF] via-white to-white overflow-hidden border-b border-[#E2E8F0]">
        <!-- Accent Glows -->
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-[#BFDBFE]/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center gap-2 text-sm text-[#475569] mb-8">
                <a href="{{ route('home') }}" class="hover:text-[#2563EB] transition-colors flex items-center gap-1 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Beranda
                </a>
                <span>/</span>
                <a href="{{ route('home') }}#portfolio" class="hover:text-[#2563EB] transition-colors font-medium">Portofolio</a>
                <span>/</span>
                <span class="text-[#0F172A] font-semibold truncate max-w-xs">{{ $portfolio->title }}</span>
            </nav>

            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-block text-xs font-bold tracking-wider uppercase text-[#2563EB] bg-[#EFF6FF] px-3.5 py-1.5 rounded-full border border-[#BFDBFE]">
                        {{ $portfolio->category }}
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#0F172A] leading-tight">
                        {{ $portfolio->title }}
                    </h1>
                    @if($portfolio->short_description)
                        <p class="text-lg text-[#475569] leading-relaxed">
                            {{ $portfolio->short_description }}
                        </p>
                    @endif

                    <div class="pt-4 flex flex-wrap gap-4 items-center">
                        @if($portfolio->url)
                            <a href="{{ $portfolio->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#3B82F6] text-white font-semibold px-6 py-3.5 rounded-xl shadow-lg shadow-[#2563EB]/25 hover:shadow-xl transition-all duration-300">
                                <span>Kunjungi Website Live</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        @endif
                        <a href="{{ route('home') }}#portfolio" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-[#0F172A] border border-[#E2E8F0] font-semibold px-6 py-3.5 rounded-xl transition-all">
                            &larr; Lihat Portofolio Lainnya
                        </a>
                    </div>
                </div>

                <!-- Meta Cards -->
                <div class="lg:col-span-5 bg-white p-8 rounded-2xl border border-[#E2E8F0] shadow-lg space-y-6">
                    <h3 class="text-lg font-bold text-[#0F172A] pb-4 border-b border-[#E2E8F0]">Informasi Proyek</h3>
                    
                    <div class="space-y-4 text-sm">
                        @if($portfolio->client_name)
                            <div class="flex justify-between items-center">
                                <span class="text-[#475569] font-medium">Klien:</span>
                                <span class="font-bold text-[#0F172A]">{{ $portfolio->client_name }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between items-center">
                            <span class="text-[#475569] font-medium">Kategori:</span>
                            <span class="font-semibold text-[#2563EB] bg-[#EFF6FF] px-2.5 py-0.5 rounded-md border border-[#BFDBFE]">
                                {{ $portfolio->category }}
                            </span>
                        </div>

                        @if($portfolio->technologies)
                            <div class="pt-2">
                                <span class="text-[#475569] font-medium block mb-2">Teknologi Digunakan:</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(explode(',', $portfolio->technologies) as $tech)
                                        <span class="bg-slate-100 text-[#0F172A] text-xs font-semibold px-2.5 py-1 rounded-md">
                                            {{ trim($tech) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Portfolio Showcase Slider & Content -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">

            @php
                $galleryUrls = $portfolio->gallery_urls;
                $totalSlides = count($galleryUrls);
            @endphp

            <!-- High Performance Alpine.js Multi-Image Carousel / Slider (Drag, Touch & Keyboards Supported) -->
            <div class="bg-white rounded-3xl overflow-hidden border border-[#E2E8F0] shadow-xl mb-16 select-none"
                @keydown.window.left="prev()"
                @keydown.window.right="next()"
                x-data="{
                    active: 0,
                    slides: {{ json_encode($galleryUrls) }},
                    startX: 0,
                    endX: 0,
                    isDragging: false,
                    next() { this.active = (this.active + 1) % this.slides.length },
                    prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length },
                    touchStart(e) {
                        this.startX = e.touches ? e.touches[0].clientX : e.clientX;
                        this.isDragging = true;
                    },
                    touchMove(e) {
                        if (!this.isDragging) return;
                        this.endX = e.touches ? e.touches[0].clientX : e.clientX;
                    },
                    touchEnd() {
                        if (!this.isDragging) return;
                        this.isDragging = false;
                        if (this.startX && this.endX) {
                            const diff = this.startX - this.endX;
                            if (Math.abs(diff) > 40) {
                                if (diff > 0) { this.next(); }
                                else { this.prev(); }
                            }
                        }
                        this.startX = 0;
                        this.endX = 0;
                    }
                }"
                @mousedown="touchStart($event)"
                @mousemove="touchMove($event)"
                @mouseup="touchEnd()"
                @mouseleave="touchEnd()"
                @touchstart="touchStart($event)"
                @touchmove="touchMove($event)"
                @touchend="touchEnd()">
                <!-- Browser Header Accent & Counter -->
                <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="w-3.5 h-3.5 rounded-full bg-red-400"></div>
                        <div class="w-3.5 h-3.5 rounded-full bg-yellow-400"></div>
                        <div class="w-3.5 h-3.5 rounded-full bg-green-400"></div>
                    </div>
                    <div class="bg-white px-5 py-1 rounded-lg text-xs font-mono text-slate-500 border border-[#E2E8F0] truncate max-w-xs sm:max-w-md">
                        {{ $portfolio->url ?? 'https://klikweb.id/portfolio/' . $portfolio->slug }}
                    </div>
                    <div class="text-xs font-bold text-[#2563EB] bg-white px-3 py-1 rounded-md border border-[#BFDBFE]">
                        <span x-text="active + 1"></span> / {{ $totalSlides }} Foto
                    </div>
                </div>

                <!-- Slider Display Area -->
                <div class="relative bg-slate-900 p-4 sm:p-8 flex items-center justify-center min-h-[420px] lg:min-h-[580px] overflow-hidden">
                    <template x-for="(src, index) in slides" :key="index">
                        <div x-show="active === index"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="w-full flex items-center justify-center">
                            <img :src="src" :alt="'{{ e($portfolio->title) }} Screenshot ' + (index + 1)"
                                decoding="async"
                                loading="lazy"
                                class="max-w-full h-auto max-h-[680px] object-contain rounded-xl shadow-2xl">
                        </div>
                    </template>

                    <!-- Navigation Arrow Buttons (if more than 1 image) -->
                    <template x-if="slides.length > 1">
                        <div>
                            <button @click="prev()" type="button" aria-label="Sebelumnya" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-black/60 hover:bg-[#2563EB] text-white flex items-center justify-center backdrop-blur-sm transition-all shadow-lg hover:scale-110">
                                &#10094;
                            </button>
                            <button @click="next()" type="button" aria-label="Berikutnya" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-black/60 hover:bg-[#2563EB] text-white flex items-center justify-center backdrop-blur-sm transition-all shadow-lg hover:scale-110">
                                &#10095;
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Thumbnail Navigation Strip -->
                <template x-if="slides.length > 1">
                    <div class="bg-slate-100 p-4 border-t border-[#E2E8F0] flex items-center justify-center gap-3 overflow-x-auto">
                        <template x-for="(src, index) in slides" :key="'thumb-' + index">
                            <button @click="active = index" type="button"
                                :class="active === index ? 'ring-4 ring-[#2563EB] scale-105 border-white' : 'opacity-60 hover:opacity-100'"
                                class="relative w-20 h-14 sm:w-24 sm:h-16 rounded-xl overflow-hidden border-2 transition-all flex-shrink-0 bg-slate-200">
                                <img :src="src" alt="Thumbnail" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Full Project Description & Features Showcase -->
            <div class="max-w-4xl mx-auto">
                <div class="bg-white p-8 sm:p-12 rounded-3xl border border-[#E2E8F0] shadow-sm">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] mb-8 pb-4 border-b border-[#E2E8F0] flex items-center gap-3">
                        <span class="w-4 h-4 rounded-full bg-[#2563EB]"></span>
                        Penjelasan & Fitur Utama Proyek
                    </h2>

                    @if($portfolio->description)
                        <div class="rich-content max-w-none text-[#0F172A]">
                            {!! $portfolio->description !!}
                        </div>
                    @else
                        <p class="text-[#475569] italic">
                            Proyek ini dirancang secara khusus dengan standar tinggi untuk mengoptimalkan tampilan dan performa bisnis klien di ranah digital.
                        </p>
                    @endif
                </div>
            </div>

        </div>
    </section>

    <!-- Other Portfolios / Related Section -->
    @if(isset($otherPortfolios) && $otherPortfolios->count() > 0)
        <section class="py-16 bg-[#EFF6FF] border-t border-[#E2E8F0]">
            <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
                <h3 class="text-2xl font-bold text-[#0F172A] mb-8 text-center">Portofolio Lainnya</h3>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($otherPortfolios as $other)
                        <a href="{{ route('portfolio.show', $other->slug) }}" class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-md hover:shadow-xl transition-all duration-300 group block">
                            <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                                    <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                                    <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                                </div>
                                <span class="text-[11px] font-semibold text-[#2563EB] uppercase tracking-wider bg-white px-2.5 py-0.5 rounded-md border border-[#BFDBFE]">
                                    {{ $other->category }}
                                </span>
                            </div>
                            <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2">
                                <img src="{{ $other->image_url }}" alt="{{ $other->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                            </div>
                            <div class="p-5">
                                <h4 class="font-bold text-[#0F172A] text-lg mt-1 group-hover:text-[#2563EB] transition-colors line-clamp-1">
                                    {{ $other->title }}
                                </h4>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
