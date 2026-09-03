@props(['teams' => null])

@php
    if (is_null($teams)) {
        $members = \App\Models\TeamMember::where('is_active', true)->orderBy('order', 'asc')->get();
    } else {
        $members = $teams;
    }
@endphp

@if($members->count() > 0)
<section id="team" class="relative py-12 sm:py-20 bg-[#EFF6FF] overflow-hidden">
    <!-- Background Accents -->
    <div class="absolute top-[15%] right-[-5%] w-80 lg:w-[450px] opacity-15 pointer-events-none">
        <img src="{{ asset('images/compro/Union (6).webp') }}" alt="" width="450" height="450" decoding="async" loading="lazy" class="w-full h-auto">
    </div>
    <div class="absolute bottom-[-100px] left-[-100px] w-[500px] h-[500px] bg-[#2563EB]/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
        <!-- Section Header (Responsive Mobile Font Sizes) -->
        <div class="text-center max-w-3xl mx-auto mb-10 sm:mb-16">
            <span class="inline-block text-[11px] sm:text-xs font-bold tracking-widest uppercase text-[#2563EB] bg-white px-3.5 sm:px-4 py-1 sm:py-1.5 rounded-full border border-[#BFDBFE] shadow-sm">
                TIM DEVELOPER EXPERT KLIKWEB
            </span>
            <h2 class="mt-3 sm:mt-4 text-2xl sm:text-3xl lg:text-[40px] font-bold text-[#0F172A] leading-snug lg:leading-tight">
                Tim Pengembang Berpengalaman di Balik Website Anda
            </h2>
            <p class="mt-3 sm:mt-4 text-sm sm:text-base text-[#475569] leading-relaxed">
                Setiap proyek ditangani langsung oleh talenta pengembang terbaik yang berpengalaman dalam arsitektur web modern, keamanan data, optimasi performa, dan integrasi AI pintar.
            </p>
        </div>

        <!-- Team Members Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
            @foreach($members as $member)
                <a href="{{ route('team.show', $member->slug) }}" class="group bg-white rounded-3xl p-6 sm:p-8 border border-[#E2E8F0] shadow-md hover:shadow-2xl hover:border-[#2563EB]/40 transition-all duration-300 flex flex-col items-center text-center relative overflow-hidden block">
                    <!-- Top Gradient Glow Accent -->
                    <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-[#2563EB] via-indigo-600 to-blue-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                    <!-- Circular Avatar Profile -->
                    <div class="relative mb-5 sm:mb-6">
                        <div class="w-24 h-24 sm:w-32 sm:h-32 rounded-full p-1 bg-gradient-to-tr from-[#2563EB] via-indigo-500 to-sky-400 group-hover:scale-105 transition-transform duration-300 shadow-xl">
                            <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" width="128" height="128" loading="lazy" decoding="async" class="w-full h-full object-cover rounded-full border-2 border-white">
                        </div>
                        <span class="absolute bottom-1 right-1 w-4 h-4 sm:w-5 sm:h-5 rounded-full bg-emerald-500 border-2 border-white flex items-center justify-center text-[9px] sm:text-[10px] text-white" title="Aktif Ready Project">
                            ✓
                        </span>
                    </div>

                    <!-- Member Title & Role -->
                    <h3 class="text-lg sm:text-xl font-bold text-[#0F172A] group-hover:text-[#2563EB] transition-colors leading-snug">
                        {{ $member->name }}
                    </h3>
                    <span class="inline-block text-[11px] sm:text-xs font-bold text-[#2563EB] bg-[#EFF6FF] px-2.5 sm:px-3 py-0.5 sm:py-1 rounded-full border border-[#BFDBFE] mt-2">
                        {{ $member->role }}
                    </span>

                    <!-- Bio Snippet -->
                    @if($member->bio)
                        <p class="text-xs text-[#475569] mt-3 sm:mt-4 line-clamp-2 leading-relaxed">
                            {{ $member->bio }}
                        </p>
                    @endif

                    <!-- Action Button CTA -->
                    <div class="mt-5 sm:mt-6 pt-4 border-t border-[#E2E8F0] w-full flex items-center justify-center gap-2 text-xs font-bold text-[#2563EB] group-hover:translate-x-1 transition-transform">
                        <span>Lihat Biodata & Sertifikat</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
