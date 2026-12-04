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
                <a href="{{ route('home') }}#home" class="hover:text-[#2563EB] transition-colors flex items-center gap-1 font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 001 1m-6 0h6"/>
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
                    @if($portfolio->project_label)<p class="text-sm text-[#2563EB] font-semibold">{{ $portfolio->project_label }}</p>@endif
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#0F172A] leading-tight">
                        {{ $portfolio->title }}
                    </h1>
                    @if($portfolio->short_description)
                        <p class="text-lg text-[#475569] leading-relaxed">
                            {{ $portfolio->short_description }}
                        </p>
                    @endif

                    <div class="pt-4 flex flex-wrap gap-4 items-center">
                        @if(!empty($portfolio->url) && trim($portfolio->url) !== '')
                            <a href="{{ $portfolio->url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#3B82F6] text-white font-semibold px-6 py-3.5 rounded-xl shadow-lg shadow-[#2563EB]/25 hover:shadow-xl transition-all duration-300">
                                <span>Lihat Website</span>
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
                        @if(!empty($portfolio->client_name) && trim($portfolio->client_name) !== '')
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

                        @if(!empty($portfolio->technologies) && trim($portfolio->technologies) !== '')
                            <div class="pt-2">
                                <span class="text-[#475569] font-medium block mb-2">Teknologi Digunakan:</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach(array_filter(array_map('trim', explode(',', $portfolio->technologies))) as $tech)
                                        @if($tech !== '')
                                            <span class="bg-slate-100 text-[#0F172A] text-xs font-semibold px-2.5 py-1 rounded-md border border-[#E2E8F0]">
                                                {{ $tech }}
                                            </span>
                                        @endif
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
    <section class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 lg:px-10">

            @php
                $galleryUrls = $portfolio->gallery_urls;
                $totalSlides = count($galleryUrls);
            @endphp

            <!-- High Performance Alpine.js Multi-Image Carousel / Slider (Responsive, Touch Swipe & Fullscreen Mode) -->
            <div class="bg-white rounded-3xl overflow-hidden border border-[#E2E8F0] shadow-xl mb-16 select-none"
                @keydown.window.left="prev()"
                @keydown.window.right="next()"
                @keydown.window.escape="isFullscreen = false"
                x-data="{
                    active: 0,
                    slides: {{ json_encode($galleryUrls) }},
                    isFullscreen: false,
                    startX: 0,
                    endX: 0,
                    isDragging: false,
                    next() { this.active = (this.active + 1) % this.slides.length },
                    prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length },
                    toggleFullscreen() { this.isFullscreen = !this.isFullscreen; },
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
                            if (Math.abs(diff) > 35) {
                                if (diff > 0) { this.next(); }
                                else { this.prev(); }
                            }
                        }
                        this.startX = 0;
                        this.endX = 0;
                    }
                }">

                <!-- Browser Header Accent, URL & Fullscreen Button -->
                <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 sm:px-6 py-3.5 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-green-400"></div>
                    </div>
                    
                    <div class="bg-white px-4 py-1 rounded-lg text-[11px] sm:text-xs font-mono text-slate-500 border border-[#E2E8F0] truncate max-w-[160px] sm:max-w-md">
                        {{ $portfolio->url ?? 'https://klikweb.id/portfolio/' . $portfolio->slug }}
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Slide Counter Badge -->
                        <div class="text-xs font-bold text-[#2563EB] bg-white px-2.5 py-1 rounded-lg border border-[#BFDBFE]">
                            <span x-text="active + 1"></span> / {{ $totalSlides }}
                        </div>

                        <!-- Fullscreen Toggle Button -->
                        <button @click="toggleFullscreen()" type="button" title="Perbesar Layar (Fullscreen)"
                            class="inline-flex items-center gap-1.5 bg-white hover:bg-[#2563EB] hover:text-white text-[#0F172A] px-2.5 py-1 rounded-lg text-xs font-bold border border-[#E2E8F0] transition-all shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                            </svg>
                            <span class="hidden sm:inline">Fullscreen</span>
                        </button>
                    </div>
                </div>

                <!-- Flexible Slider Container (Responsive Aspect-Ratio 16/9, No Giant Empty Space) -->
                <div class="relative w-full aspect-[16/10] sm:aspect-[16/9] bg-slate-950 flex items-center justify-center p-2 sm:p-4 overflow-hidden touch-pan-y"
                    @mousedown="touchStart($event)"
                    @mousemove="touchMove($event)"
                    @mouseup="touchEnd()"
                    @mouseleave="touchEnd()"
                    @touchstart="touchStart($event)"
                    @touchmove="touchMove($event)"
                    @touchend="touchEnd()">

                    <template x-for="(src, index) in slides" :key="index">
                        <div x-show="active === index"
                            x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 scale-95"
                            x-transition:enter-end="opacity-100 scale-100"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 scale-95"
                            class="w-full h-full flex items-center justify-center">
                            <img :src="src" :alt="'{{ e($portfolio->title) }} Screenshot ' + (index + 1)"
                                decoding="async"
                                loading="lazy"
                                class="w-full h-full max-h-[85vh] object-contain rounded-xl shadow-2xl pointer-events-none">
                        </div>
                    </template>

                    <!-- Sleek Arrow Navigation Buttons (Sized for Mobile & Tablet without covering chart) -->
                    <template x-if="slides.length > 1">
                        <div>
                            <button @click="prev()" type="button" aria-label="Sebelumnya"
                                class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-black/60 hover:bg-[#2563EB] text-white flex items-center justify-center backdrop-blur-sm transition-all shadow-lg hover:scale-110 border border-white/20">
                                &#10094;
                            </button>
                            <button @click="next()" type="button" aria-label="Berikutnya"
                                class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-black/60 hover:bg-[#2563EB] text-white flex items-center justify-center backdrop-blur-sm transition-all shadow-lg hover:scale-110 border border-white/20">
                                &#10095;
                            </button>
                        </div>
                    </template>
                </div>

                <!-- Non-Cutoff Thumbnail Navigation Strip (Proper Bottom Padding & Overflow) -->
                <template x-if="slides.length > 1">
                    <div class="bg-slate-100/90 backdrop-blur-sm px-4 pt-3.5 pb-4 border-t border-[#E2E8F0] flex items-center justify-start sm:justify-center gap-3 overflow-x-auto overflow-y-hidden scrollbar-none touch-pan-x">
                        <template x-for="(src, index) in slides" :key="'thumb-' + index">
                            <button @click="active = index" type="button"
                                :class="active === index ? 'ring-2 sm:ring-4 ring-[#2563EB] scale-105 border-white opacity-100' : 'opacity-50 hover:opacity-100'"
                                class="relative w-16 h-11 sm:w-24 sm:h-16 rounded-xl overflow-hidden border-2 transition-all flex-shrink-0 bg-slate-200 focus:outline-none">
                                <img :src="src" alt="Thumbnail" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>
                </template>

                <!-- Fullscreen Overlay Modal (Controls Located STRICTLY BELOW Image) -->
                <template x-teleport="body">
                    <div x-show="isFullscreen"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="fixed inset-0 z-[9999] bg-black/95 backdrop-blur-md flex flex-col justify-between p-3 sm:p-6 select-none"
                        @keydown.window.escape="isFullscreen = false">

                        <!-- Top Header in Fullscreen -->
                        <div class="flex items-center justify-between gap-4 text-white pb-3 border-b border-white/10">
                            <div class="flex items-center gap-3 truncate">
                                <span class="text-xs sm:text-sm font-bold text-[#BFDBFE] bg-white/10 px-3 py-1 rounded-full border border-white/20">
                                    <span x-text="active + 1"></span> / <span x-text="slides.length"></span> Foto
                                </span>
                                <h4 class="text-sm sm:text-base font-bold truncate text-slate-200 hidden sm:block">
                                    {{ e($portfolio->title) }}
                                </h4>
                            </div>

                            <button @click="isFullscreen = false" type="button" class="inline-flex items-center gap-2 bg-white/10 hover:bg-rose-600 text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all border border-white/20">
                                <span>Tutup Fullscreen</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Center Image Showcase in Fullscreen -->
                        <div class="relative flex-1 flex items-center justify-center py-4 overflow-hidden touch-pan-y"
                            @mousedown="touchStart($event)"
                            @mousemove="touchMove($event)"
                            @mouseup="touchEnd()"
                            @mouseleave="touchEnd()"
                            @touchstart="touchStart($event)"
                            @touchmove="touchMove($event)"
                            @touchend="touchEnd()">

                            <template x-for="(src, index) in slides" :key="'fs-' + index">
                                <div x-show="active === index"
                                    x-transition:enter="transition ease-out duration-300"
                                    x-transition:enter-start="opacity-0 scale-95"
                                    x-transition:enter-end="opacity-100 scale-100"
                                    x-transition:leave="transition ease-in duration-200"
                                    x-transition:leave-start="opacity-100 scale-100"
                                    x-transition:leave-end="opacity-0 scale-95"
                                    class="w-full h-full flex items-center justify-center">
                                    <img :src="src" :alt="'{{ e($portfolio->title) }} Screenshot ' + (index + 1)"
                                        class="max-w-full max-h-[75vh] sm:max-h-[82vh] object-contain rounded-xl shadow-2xl pointer-events-none">
                                </div>
                            </template>
                        </div>

                        <!-- Dedicated Bottom Navigation Bar in Fullscreen (STRICTLY BELOW IMAGE, 1-ROW FLEX) -->
                        <div class="pt-3 border-t border-white/10 flex items-center justify-between gap-2 sm:gap-4 w-full">
                            <button @click="prev()" type="button" class="flex-shrink-0 px-3.5 sm:px-5 py-2 sm:py-2.5 bg-white/10 hover:bg-[#2563EB] text-white rounded-xl text-xs sm:text-sm font-bold transition-all border border-white/20 flex items-center justify-center gap-1.5 shadow-md">
                                <span>&#10094;</span>
                                <span class="hidden sm:inline">Sebelumnya</span>
                            </button>

                            <!-- Fullscreen Strip (Hidden Native Scrollbar) -->
                            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 max-w-[200px] sm:max-w-md touch-pan-x" style="-ms-overflow-style: none; scrollbar-width: none;">
                                <template x-for="(src, index) in slides" :key="'fs-thumb-' + index">
                                    <button @click="active = index" type="button"
                                        :class="active === index ? 'ring-2 ring-[#2563EB] scale-110 border-white opacity-100' : 'opacity-40 hover:opacity-100'"
                                        class="w-10 h-7 sm:w-12 sm:h-8 rounded-lg overflow-hidden border border-white/30 transition-all flex-shrink-0 bg-slate-800 focus:outline-none">
                                        <img :src="src" alt="Thumbnail" class="w-full h-full object-cover">
                                    </button>
                                </template>
                            </div>

                            <button @click="next()" type="button" class="flex-shrink-0 px-3.5 sm:px-5 py-2 sm:py-2.5 bg-white/10 hover:bg-[#2563EB] text-white rounded-xl text-xs sm:text-sm font-bold transition-all border border-white/20 flex items-center justify-center gap-1.5 shadow-md">
                                <span class="hidden sm:inline">Berikutnya</span>
                                <span>&#10095;</span>
                            </button>
                        </div>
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
