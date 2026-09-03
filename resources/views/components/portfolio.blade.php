@props(['portfolios' => null])

@php
    if (is_null($portfolios)) {
        $items = \App\Models\Portfolio::where('is_featured', true)->orderBy('order', 'asc')->orderBy('created_at', 'desc')->get();
    } else {
        $items = $portfolios;
    }
    $totalCount = \App\Models\Portfolio::count();
@endphp

<section id="portfolio" class="relative pt-3 sm:pt-6 pb-8 sm:pb-14 lg:pb-16 bg-white overflow-hidden">
    <!-- Star Accent Background -->
    <div class="absolute bottom-[5%] right-[-5%] w-80 lg:w-[450px] opacity-15 pointer-events-none">
        <img src="{{ asset('images/compro/Union (3).webp') }}" alt="" width="450" height="450" decoding="async" loading="lazy" class="w-full h-auto">
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">
        <div class="text-center mb-5 sm:mb-8 lg:mb-10">
            <span class="inline-block text-xs font-semibold tracking-wider uppercase text-[#2563EB] bg-[#EFF6FF] px-3.5 py-1 rounded-full border border-[#BFDBFE]">
                PORTOFOLIO
            </span>
            <h2 class="mt-2 text-2xl sm:text-3xl lg:text-[36px] font-bold text-[#0F172A] leading-tight">
                Beberapa Hasil Pengembangan Website
            </h2>
            <p class="mt-2 text-xs sm:text-base text-[#475569] max-w-3xl mx-auto leading-relaxed">
                Setiap proyek yang kami kerjakan dirancang sesuai kebutuhan spesifik klien untuk meningkatkan kredibilitas dan konversi bisnis.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
            @forelse($items->take(6) as $item)
                <a href="{{ route('portfolio.show', $item->slug) }}" class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-sm hover:shadow-xl transition-all duration-300 group block">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-3.5 sm:px-4 py-2.5 sm:py-3 flex items-center justify-between">
                        <div class="flex items-center gap-1.5">
                            <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                            <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                        </div>
                        <span class="text-[10px] sm:text-[11px] font-semibold text-[#2563EB] uppercase tracking-wider bg-white px-2 py-0.5 rounded-md border border-[#BFDBFE]">
                            {{ $item->category }}
                        </span>
                    </div>

                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2 relative">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" width="400" height="300" loading="lazy" decoding="async" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>

                    <div class="p-4 sm:p-5 border-t border-[#E2E8F0]/50">
                        <h3 class="font-bold text-[#0F172A] text-base sm:text-lg group-hover:text-[#2563EB] transition-colors line-clamp-1">
                            {{ $item->title }}
                        </h3>
                        @if($item->short_description)
                            <p class="text-xs text-[#475569] mt-1 line-clamp-2 leading-relaxed">
                                {{ $item->short_description }}
                            </p>
                        @endif
                        <div class="mt-2.5 flex items-center text-xs font-bold text-[#2563EB] group-hover:translate-x-1 transition-transform">
                            <span>Lihat Detail Proyek</span>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                <!-- Fallback static items if no database record -->
                <div class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                    </div>
                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2">
                        <img src="{{ asset('images/compro/porto1.png') }}" alt="Portfolio 1" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                    </div>
                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2">
                        <img src="{{ asset('images/compro/porto2.png') }}" alt="Portfolio 2" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-sm hover:shadow-xl transition-all duration-300 group">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                    </div>
                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2">
                        <img src="{{ asset('images/compro/porto3.png') }}" alt="Portfolio 3" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Lihat Portofolio Selengkapnya Button (Show if > 5 items or when user wants to see catalog) -->
        @if($totalCount > 5 || count($items) > 5)
            <div class="mt-8 sm:mt-12 text-center">
                <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2.5 bg-[#2563EB] hover:bg-[#1D4ED8] text-white font-bold text-xs sm:text-sm px-7 py-3.5 rounded-2xl shadow-lg shadow-[#2563EB]/25 hover:shadow-xl transition-all transform hover:scale-105">
                    <span>Lihat Portofolio Selengkapnya ({{ $totalCount > 0 ? $totalCount : count($items) }} Proyek)</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        @endif
    </div>
</section>
