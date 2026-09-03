<x-layouts.app 
    :title="$member->name . ' - ' . $member->role . ' | Tim KlikWeb Dev'"
    :metaDescription="'Profil profesional ' . $member->name . ' - ' . $member->role . ' di KlikWeb. Lihat portofolio proyek, sertifikat keahlian, dan CV resmi.'"
    :ogImage="$member->avatar_url">

    <div class="bg-slate-50 min-h-screen pt-28 pb-20">
        <div class="max-w-6xl mx-auto px-6 sm:px-8 lg:px-10 space-y-10">

            <!-- Breadcrumb Navigation -->
            <nav class="flex items-center text-xs font-semibold text-[#475569] gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#2563EB]">Beranda</a>
                <span>/</span>
                <a href="{{ route('home') }}#team" class="hover:text-[#2563EB]">Tim Developer</a>
                <span>/</span>
                <span class="text-[#0F172A] font-bold">{{ $member->name }}</span>
            </nav>

            <!-- Main Hero Profile Header Card -->
            <div class="bg-white rounded-3xl p-8 sm:p-10 border border-[#E2E8F0] shadow-xl relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-3 bg-gradient-to-r from-[#2563EB] via-indigo-600 to-sky-500"></div>

                <div class="flex flex-col md:flex-row items-center md:items-start gap-8">
                    <!-- Circular Avatar -->
                    <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-full p-1.5 bg-gradient-to-tr from-[#2563EB] via-indigo-500 to-sky-400 shadow-2xl flex-shrink-0">
                        <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" width="176" height="176" class="w-full h-full object-cover rounded-full border-4 border-white shadow-inner">
                    </div>

                    <!-- Profile Bio Info -->
                    <div class="flex-1 text-center md:text-left space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0F172A] tracking-tight">
                                    {{ $member->name }}
                                </h1>
                                <p class="text-base sm:text-lg font-bold text-[#2563EB] mt-1">
                                    {{ $member->role }}
                                </p>
                            </div>

                            <!-- CV Download CTA Button -->
                            @if($member->cv_url)
                                <a href="{{ $member->cv_url }}" target="_blank" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-2xl font-bold text-xs sm:text-sm shadow-md transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    <span>Download CV Resmi (.PDF)</span>
                                </a>
                            @endif
                        </div>

                        <!-- Bio Text -->
                        @if($member->bio)
                            <p class="text-sm sm:text-base text-[#475569] leading-relaxed max-w-3xl">
                                {{ $member->bio }}
                            </p>
                        @endif

                        <!-- Specializations List -->
                        @if($member->specializations)
                            <div class="pt-2">
                                <h4 class="text-xs font-bold text-[#0F172A] uppercase tracking-wider mb-2">Keahlian Utama & Tech Stack:</h4>
                                <div class="flex flex-wrap justify-center md:justify-start gap-2">
                                    @foreach(explode(',', $member->specializations) as $spec)
                                        <span class="text-xs font-bold text-[#2563EB] bg-[#EFF6FF] border border-[#BFDBFE] px-3 py-1 rounded-xl">
                                            ⚡ {{ trim($spec) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Social & Direct Contact Links -->
                        <div class="pt-4 flex flex-wrap items-center justify-center md:justify-start gap-3 border-t border-[#E2E8F0]">
                            @if($member->whatsapp_number)
                                <a href="https://wa.me/{{ $member->whatsapp_number }}?text={{ urlencode('Halo ' . $member->name . ', saya tertarik berkonsultasi mengenai proyek website di KlikWeb.') }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white px-4 py-2 rounded-xl border border-emerald-300 transition-all">
                                    💬 Chat Direct WhatsApp
                                </a>
                            @endif

                            @if($member->github_url)
                                <a href="{{ $member->github_url }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold bg-slate-100 text-[#0F172A] hover:bg-slate-900 hover:text-white px-4 py-2 rounded-xl border border-slate-300 transition-all">
                                    🐙 GitHub Profile
                                </a>
                            @endif

                            @if($member->linkedin_url)
                                <a href="{{ $member->linkedin_url }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white px-4 py-2 rounded-xl border border-blue-300 transition-all">
                                    💼 LinkedIn Profile
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid 2 Column: Certificates Gallery & Projects Handled -->
            <div class="grid lg:grid-cols-2 gap-8">
                
                <!-- Section 1: Sertifikat & Lisensi Resmi -->
                <div class="bg-white rounded-3xl p-8 border border-[#E2E8F0] shadow-lg space-y-6">
                    <div class="flex items-center gap-3 border-b border-[#E2E8F0] pb-4">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold border border-amber-200">
                            📜
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-[#0F172A]">Sertifikat & Lisensi Resmi</h3>
                            <p class="text-xs text-[#475569]">Sertifikasi keahlian teknis yang diakui secara internasional</p>
                        </div>
                    </div>

                    @if(!empty($member->certificates) && count($member->certificates) > 0)
                        <div class="space-y-4">
                            @foreach($member->certificates as $cert)
                                <div class="bg-slate-50 p-4 rounded-2xl border border-[#E2E8F0] flex items-center justify-between gap-4 hover:border-amber-400 transition-all">
                                    <div class="space-y-1">
                                        <h4 class="font-bold text-sm text-[#0F172A]">{{ $cert['title'] ?? 'Sertifikat Keahlian' }}</h4>
                                        <p class="text-xs text-[#475569]">{{ $cert['issuer'] ?? 'Penerbit Sertifikat' }}</p>
                                    </div>
                                    <span class="text-xs font-extrabold text-amber-700 bg-amber-100 px-3 py-1 rounded-full flex-shrink-0">
                                        {{ $cert['year'] ?? date('Y') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-slate-400 text-sm">
                            Sertifikat akan segera diperbarui.
                        </div>
                    @endif
                </div>

                <!-- Section 2: Daftar Proyek & Portofolio Yang Pernah Dibuat -->
                <div class="bg-white rounded-3xl p-8 border border-[#E2E8F0] shadow-lg space-y-6">
                    <div class="flex items-center gap-3 border-b border-[#E2E8F0] pb-4">
                        <div class="w-10 h-10 rounded-2xl bg-blue-50 text-[#2563EB] flex items-center justify-center text-xl font-bold border border-blue-200">
                            🚀
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-[#0F172A]">Proyek & Portofolio Yang Pernah Dibuat</h3>
                            <p class="text-xs text-[#475569]">Daftar proyek sistem & website yang pernah ditangani</p>
                        </div>
                    </div>

                    @if(!empty($member->projects_handled) && count($member->projects_handled) > 0)
                        <div class="space-y-4">
                            @foreach($member->projects_handled as $proj)
                                <div class="bg-slate-50 p-4 rounded-2xl border border-[#E2E8F0] space-y-1 hover:border-[#2563EB] transition-all">
                                    <div class="flex items-center justify-between gap-2">
                                        <h4 class="font-bold text-sm text-[#0F172A]">{{ $proj['title'] ?? 'Proyek Website' }}</h4>
                                        <span class="text-[11px] font-bold text-[#2563EB] bg-[#EFF6FF] px-2.5 py-0.5 rounded-md border border-[#BFDBFE]">
                                            {{ $proj['role'] ?? 'Developer' }}
                                        </span>
                                    </div>
                                    @if(!empty($proj['desc']))
                                        <p class="text-xs text-[#475569] leading-relaxed pt-1">
                                            {{ $proj['desc'] }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-slate-400 text-sm">
                            Daftar proyek akan segera diperbarui.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Navigation Back to Team List -->
            <div class="text-center pt-6">
                <a href="{{ route('home') }}#team" class="inline-flex items-center gap-2 text-sm font-bold text-[#2563EB] hover:underline">
                    <span>&larr; Kembali ke Daftar Tim Developer KlikWeb</span>
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
