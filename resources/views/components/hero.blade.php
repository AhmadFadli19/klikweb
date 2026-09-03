@props(['settings' => null])

@php
    $heroTitle = $settings['hero_title'] ?? null;
    $heroDescription = $settings['hero_description'] ?? null;
@endphp

<section id="home" class="relative min-h-auto bg-[#EFF6FF] overflow-hidden pt-20 sm:pt-24 lg:pt-28 pb-6 sm:pb-8 lg:pb-10">
    <!-- Star Glow Accent from logo_compro zip -->
    <div class="absolute top-[10%] right-[-5%] w-[450px] sm:w-[550px] lg:w-[680px] pointer-events-none opacity-80 z-0">
        <img src="{{ asset('images/compro/Union (6).webp') }}" alt="" width="680" height="680" decoding="async" loading="lazy" class="w-full h-auto">
    </div>
    <div class="absolute top-[-100px] left-[-100px] w-[500px] h-[500px] bg-[#2563EB]/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <!-- Left Text Content -->
            <div class="max-w-xl text-left">
                <!-- Compact Visual Mockup on Mobile (Placed right above the main title) -->
                <div class="lg:hidden w-full max-w-[240px] sm:max-w-[320px] mx-auto mb-5 drop-shadow-xl">
                    <div class="relative">
                        <img src="{{ asset('images/compro/homeheader.png') }}" alt="KlikWeb Browser Preview" width="320" height="220" fetchpriority="high" decoding="async" class="w-full h-auto drop-shadow-md">
                        <div class="absolute inset-0 flex items-center justify-center px-4 pt-8 sm:pt-10 pb-4">
                            <img src="{{ asset('images/compro/logo.webp') }}" alt="KlikWeb Logo" width="220" height="60" fetchpriority="high" decoding="async" class="w-[78%] h-auto object-contain">
                        </div>
                    </div>
                </div>

                <h1 class="text-[26px] sm:text-[36px] lg:text-[52px] font-bold text-[#2563EB] leading-[1.2] lg:leading-[1.15] tracking-[-0.02em]">
                    @if($heroTitle)
                        {!! nl2br(e($heroTitle)) !!}
                    @else
                        Website yang Membuat<br class="hidden sm:inline">
                        Orang Percaya Sebelum Anda<br class="hidden sm:inline">
                        Menjalankan Apa-Apa
                    @endif
                </h1>
                <p class="mt-3 sm:mt-6 text-xs sm:text-base text-[#475569] leading-relaxed max-w-[480px]">
                    @if($heroDescription)
                        {{ $heroDescription }}
                    @else
                        Keputusan untuk percaya atau ragu pada sebuah bisnis sering dibuat jauh sebelum ada percakapan langsung cukup dari kesan pertama saat website dibuka. KlikWeb membantu perusahaan, kantor hukum, konsultan, dan UMKM membangun website profesional yang modern, cepat, dan dirancang khusus untuk meyakinkan orang yang belum pernah bertemu Anda sebelumnya.
                    @endif
                </p>
                <div class="mt-5 sm:mt-8 flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="#contact" class="inline-flex items-center justify-center px-5 sm:px-6 py-3 sm:py-3.5 bg-[#BFDBFE] text-[#0F172A] font-semibold text-xs sm:text-sm rounded-2xl border border-[#93C5FD] shadow-sm hover:bg-[#93C5FD] transition-all duration-300">
                        Konsultasi Gratis, Tanpa Kewajiban
                    </a>
                    <a href="#portfolio" class="inline-flex items-center justify-center px-6 sm:px-7 py-3 sm:py-3.5 bg-[#2563EB] text-white font-semibold text-xs sm:text-sm rounded-2xl shadow-md hover:bg-[#1D4ED8] transition-all duration-300">
                        Lihat Portfolio
                    </a>
                </div>
            </div>

            <!-- Right Visual Mockup on Desktop (lg:flex) -->
            <div class="relative hidden lg:flex items-center justify-end pt-0">
                <div class="relative z-10 w-full max-w-[480px] sm:max-w-[540px] drop-shadow-2xl">
                    <div class="relative transition-transform duration-500 hover:scale-[1.02]">
                        <img src="{{ asset('images/compro/homeheader.png') }}" alt="KlikWeb Browser Preview" width="540" height="380" fetchpriority="high" decoding="async" class="w-full h-auto drop-shadow-xl">
                        <div class="absolute inset-0 flex items-center justify-center px-6 pt-14 sm:pt-16 pb-8">
                            <img src="{{ asset('images/compro/logo.webp') }}" alt="KlikWeb Logo" width="340" height="100" fetchpriority="high" decoding="async" class="w-[78%] sm:w-[78%] h-auto object-contain drop-shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
