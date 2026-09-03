@props(['portfolios' => null])

@php
    if (is_null($portfolios)) {
        $items = \App\Models\Portfolio::where('is_featured', true)->orderBy('order', 'asc')->orderBy('created_at', 'desc')->get();
    } else {
        $items = $portfolios;
    }
@endphp

<section id="portfolio" class="relative pt-4 sm:pt-6 pb-12 sm:pb-16 bg-white overflow-hidden">
    <!-- Star Accent Background -->
    <div class="absolute bottom-[5%] right-[-5%] w-80 lg:w-[450px] opacity-15 pointer-events-none">
        <img src="{{ asset('images/compro/Union (3).webp') }}" alt="" width="450" height="450" decoding="async" loading="lazy" class="w-full h-auto">
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
        <div class="text-center mb-8 sm:mb-10">
            <span class="inline-block text-sm font-semibold tracking-wider uppercase text-[#2563EB] bg-[#EFF6FF] px-4 py-1.5 rounded-full border border-[#BFDBFE]">Portofolio</span>
            <h2 class="mt-4 text-3xl sm:text-4xl lg:text-[40px] font-bold text-[#0F172A]">
                Beberapa Hasil Pengembangan Website
            </h2>
            <p class="mt-4 text-base text-[#475569] max-w-3xl mx-auto leading-relaxed">
                Setiap proyek yang kami kerjakan dirancang sesuai kebutuhan spesifik klien. Fokus kami bukan hanya pada tampilan yang menarik, tapi juga menciptakan website yang mampu meningkatkan kredibilitas dan memberikan pengalaman terbaik bagi setiap pengunjung.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($items as $item)
                <a href="{{ route('portfolio.show', $item->slug) }}" class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-md hover:shadow-xl transition-all duration-300 group block">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                            <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                            <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                        </div>
                        <span class="text-[11px] font-semibold text-[#2563EB] uppercase tracking-wider bg-white px-2.5 py-0.5 rounded-md border border-[#BFDBFE]">
                            {{ $item->category }}
                        </span>
                    </div>

                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2 relative">
                        <img src="{{ $item->image_url }}" alt="{{ $item->title }}" width="400" height="300" loading="lazy" decoding="async" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>

                    <div class="p-5 border-t border-[#E2E8F0]/50">
                        <h3 class="font-bold text-[#0F172A] text-lg group-hover:text-[#2563EB] transition-colors line-clamp-1">
                            {{ $item->title }}
                        </h3>
                        @if($item->short_description)
                            <p class="text-xs text-[#475569] mt-1 line-clamp-2 leading-relaxed">
                                {{ $item->short_description }}
                            </p>
                        @endif
                        <div class="mt-3 flex items-center text-xs font-bold text-[#2563EB] group-hover:translate-x-1 transition-transform">
                            <span>Lihat Detail Proyek</span>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @empty
                <!-- Fallback static items if no database record -->
                <div class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                    </div>
                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2">
                        <img src="{{ asset('images/compro/porto1.png') }}" alt="Portfolio 1" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                    </div>
                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2">
                        <img src="{{ asset('images/compro/porto2.png') }}" alt="Portfolio 2" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>

                <div class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                        <div class="w-3 h-3 rounded-full bg-[#2563EB]/40"></div>
                    </div>
                    <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2">
                        <img src="{{ asset('images/compro/porto3.png') }}" alt="Portfolio 3" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
