<x-layouts.app 
    title="Katalog Portofolio Website - KlikWeb" 
    meta-description="Jelajahi seluruh karya pembuatan website profesional, e-commerce, company profile, dan aplikasi web oleh KlikWeb. Berkinerja tinggi, responsif, dan siap tingkatkan bisnis Anda.">

    <!-- Hero Header Banner -->
    <section class="relative pt-32 pb-16 bg-gradient-to-b from-[#EFF6FF] via-white to-white overflow-hidden border-b border-[#E2E8F0]">
        <div class="absolute top-0 right-1/4 w-96 h-96 bg-[#BFDBFE]/30 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-5 sm:px-8 lg:px-10 text-center">
            <!-- Breadcrumb Navigation -->
            <nav class="flex justify-center items-center gap-2 text-xs sm:text-sm text-[#475569] mb-6">
                <a href="{{ route('home') }}#home" class="hover:text-[#2563EB] transition-colors font-medium">Beranda</a>
                <span>/</span>
                <span class="text-[#0F172A] font-semibold">Katalog Portofolio</span>
            </nav>

            <span class="inline-block text-xs font-bold tracking-wider uppercase text-[#2563EB] bg-[#EFF6FF] px-4 py-1.5 rounded-full border border-[#BFDBFE] shadow-sm mb-3">
                KATALOG KARYA DIGITAL
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#0F172A] leading-tight">
                Portofolio Pengembangan Website KlikWeb
            </h1>
            <p class="mt-4 text-xs sm:text-base text-[#475569] max-w-2xl mx-auto leading-relaxed">
                Jelajahi koleksi proyek pembuatan website profesional yang telah kami rancang khusus sesuai standar industri tinggi.
            </p>

            <!-- Live Search & Autocomplete Form -->
            <div class="mt-8 max-w-3xl mx-auto space-y-4" 
                x-data="{
                    search: '{{ request('search') }}',
                    suggestions: [],
                    showDropdown: false,
                    isLoading: false,
                    async fetchSuggestions() {
                        const q = this.search.trim();
                        if (q.length < 2) {
                            this.suggestions = [];
                            this.showDropdown = false;
                            return;
                        }
                        this.isLoading = true;
                        try {
                            const res = await fetch('{{ url('/api/portfolios/search') }}?q=' + encodeURIComponent(q));
                            const data = await res.json();
                            this.suggestions = data;
                            this.showDropdown = true;
                        } catch (e) {
                            this.suggestions = [];
                        } finally {
                            this.isLoading = false;
                        }
                    },
                    selectSuggestion(url) {
                        window.location.href = url;
                    }
                }"
                @click.away="showDropdown = false">
                
                <form action="{{ route('portfolio.index') }}" method="GET" class="relative">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    <div class="flex flex-col sm:flex-row items-center gap-3 bg-white p-2.5 rounded-2xl border border-[#E2E8F0] shadow-md relative z-20">
                        <div class="relative flex-1 w-full">
                            <svg class="w-5 h-5 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" name="search" x-model="search" @input.debounce.250ms="fetchSuggestions()" @focus="if(search.trim().length >= 2) showDropdown = true;" placeholder="Ketik kata kunci (misal: E-Commerce, Corporate, Laravel)..."
                                class="w-full pl-10 pr-10 py-2.5 rounded-xl outline-none text-xs sm:text-sm text-[#0F172A] placeholder-slate-400">
                            
                            <!-- Loading Spinner inside Input -->
                            <div x-show="isLoading" x-cloak class="absolute right-3 top-1/2 -translate-y-1/2">
                                <div class="w-4 h-4 border-2 border-[#2563EB] border-t-transparent rounded-full animate-spin"></div>
                            </div>
                        </div>

                        <button type="submit" class="w-full sm:w-auto px-7 py-2.5 bg-[#2563EB] hover:bg-[#1D4ED8] text-white font-bold text-xs sm:text-sm rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                            <span>Cari Proyek</span>
                        </button>
                    </div>

                    <!-- Autocomplete Live Suggestions Dropdown -->
                    <div x-show="showDropdown && suggestions.length > 0" x-cloak
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 -translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl border border-[#BFDBFE] shadow-2xl overflow-hidden z-30 text-left">
                        <div class="p-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs text-slate-500 font-medium">
                            <span>Rekomendasi Hasil Pencarian:</span>
                            <span class="text-[11px] text-[#2563EB]" x-text="suggestions.length + ' Proyek Ditemukan'"></span>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            <template x-for="item in suggestions" :key="item.id">
                                <a :href="item.url" class="p-3 flex items-center gap-3.5 hover:bg-[#EFF6FF] transition-colors group">
                                    <div class="w-12 h-10 rounded-lg bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-200">
                                        <img :src="item.image_url" :alt="item.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="text-xs sm:text-sm font-bold text-[#0F172A] group-hover:text-[#2563EB] truncate transition-colors" x-text="item.title"></h4>
                                        <span class="text-[10px] text-[#2563EB] bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200 font-semibold" x-text="item.category"></span>
                                    </div>
                                    <svg class="w-4 h-4 text-slate-400 group-hover:text-[#2563EB] group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </template>
                        </div>
                    </div>
                </form>

                <!-- Quick Recommendation Query Chips -->
                <div class="flex flex-wrap items-center justify-center gap-1.5 text-xs">
                    <span class="text-slate-400 font-medium text-[11px]">Popular:</span>
                    <a href="{{ route('portfolio.index', ['search' => 'Company Profile']) }}" class="text-[11px] bg-white hover:bg-[#2563EB] hover:text-white text-[#2563EB] px-2.5 py-1 rounded-full border border-[#BFDBFE] transition-all shadow-sm">
                        🏢 Company Profile
                    </a>
                    <a href="{{ route('portfolio.index', ['search' => 'E-Commerce']) }}" class="text-[11px] bg-white hover:bg-[#2563EB] hover:text-white text-[#2563EB] px-2.5 py-1 rounded-full border border-[#BFDBFE] transition-all shadow-sm">
                        🛒 E-Commerce
                    </a>
                    <a href="{{ route('portfolio.index', ['search' => 'Laravel']) }}" class="text-[11px] bg-white hover:bg-[#2563EB] hover:text-white text-[#2563EB] px-2.5 py-1 rounded-full border border-[#BFDBFE] transition-all shadow-sm">
                        ⚡ Laravel
                    </a>
                    <a href="{{ route('portfolio.index', ['search' => 'Financial']) }}" class="text-[11px] bg-white hover:bg-[#2563EB] hover:text-white text-[#2563EB] px-2.5 py-1 rounded-full border border-[#BFDBFE] transition-all shadow-sm">
                        💼 Financial
                    </a>
                </div>

                <!-- Category Filter Pills -->
                @if(isset($categories) && count($categories) > 0)
                    <div class="flex items-center justify-center gap-2 overflow-x-auto no-scrollbar pt-2 pb-1" style="-ms-overflow-style: none; scrollbar-width: none;">
                        <a href="{{ route('portfolio.index') }}"
                            class="flex-shrink-0 text-xs font-bold px-4 py-2 rounded-full border transition-all shadow-sm {{ !request('category') && !request('search') ? 'bg-[#2563EB] text-white border-[#2563EB]' : 'bg-white text-[#475569] hover:bg-slate-50 border-[#E2E8F0]' }}">
                            Semua Proyek
                        </a>
                        @foreach($categories as $cat)
                            <a href="{{ route('portfolio.index', ['category' => $cat]) }}"
                                class="flex-shrink-0 text-xs font-bold px-4 py-2 rounded-full border transition-all shadow-sm {{ request('category') === $cat ? 'bg-[#2563EB] text-white border-[#2563EB]' : 'bg-white text-[#475569] hover:bg-slate-50 border-[#E2E8F0]' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Main Portfolio Catalog Grid -->
    <section class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-5 sm:px-8 lg:px-10">

            @if(request('search') || request('category'))
                <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-[#EFF6FF] border border-[#BFDBFE] p-3.5 sm:p-4 rounded-2xl shadow-sm">
                    <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-[#0F172A] min-w-0">
                        <span class="text-slate-600 font-medium">Menampilkan hasil:</span>
                        @if(request('search'))
                            <span class="font-bold text-[#2563EB] bg-white px-2.5 py-1 rounded-lg border border-[#BFDBFE] max-w-full truncate">
                                "{{ request('search') }}"
                            </span>
                        @endif
                        @if(request('category'))
                            <span class="font-bold text-[#2563EB] bg-white px-2.5 py-1 rounded-lg border border-[#BFDBFE] max-w-full truncate">
                                {{ request('category') }}
                            </span>
                        @endif
                    </div>
                    <a href="{{ route('portfolio.index') }}" class="inline-flex items-center justify-center gap-1.5 text-xs font-bold text-[#2563EB] hover:text-white bg-white hover:bg-[#2563EB] px-3 py-1.5 rounded-xl border border-[#BFDBFE] transition-all shadow-sm flex-shrink-0 self-start sm:self-auto">
                        <span>Hapus Filter</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                </div>
            @endif

            @if($portfolios->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    @foreach($portfolios as $item)
                        <a href="{{ route('portfolio.show', $item->slug) }}" class="bg-white rounded-2xl overflow-hidden border border-[#E2E8F0] shadow-sm hover:shadow-xl transition-all duration-300 group block flex flex-col justify-between">
                            <div>
                                <div class="bg-[#EFF6FF] border-b border-[#E2E8F0] px-4 py-3 flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                                        <div class="w-2.5 h-2.5 rounded-full bg-[#2563EB]/40"></div>
                                    </div>
                                    <span class="text-[11px] font-semibold text-[#2563EB] uppercase tracking-wider bg-white px-2.5 py-0.5 rounded-md border border-[#BFDBFE]">
                                        {{ $item->category }}
                                    </span>
                                </div>

                                <div class="overflow-hidden aspect-[4/3] bg-slate-50 flex items-center justify-center p-2 relative">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" decoding="async" class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-500">
                                </div>

                                <div class="p-5">
                                    <h3 class="font-bold text-[#0F172A] text-lg group-hover:text-[#2563EB] transition-colors line-clamp-1">
                                        {{ $item->title }}
                                    </h3>
                                    @if($item->short_description)
                                        <p class="text-xs text-[#475569] mt-2 line-clamp-2 leading-relaxed">
                                            {{ $item->short_description }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="p-5 pt-0 border-t border-slate-100">
                                <div class="mt-3 flex items-center justify-between text-xs font-bold text-[#2563EB]">
                                    <span>Lihat Detail Proyek</span>
                                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div class="mt-12 flex justify-center">
                    {{ $portfolios->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="text-center py-16 bg-slate-50 rounded-3xl border border-[#E2E8F0] p-8 max-w-lg mx-auto">
                    <div class="w-16 h-16 rounded-full bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center text-2xl mx-auto mb-4 border border-[#BFDBFE]">
                        🔍
                    </div>
                    <h3 class="text-lg font-bold text-[#0F172A]">Proyek Tidak Ditemukan</h3>
                    <p class="mt-2 text-xs sm:text-sm text-[#475569]">
                        Maaf, tidak ada portofolio yang cocok dengan pencarian <strong class="text-[#0F172A]">"{{ request('search') ?? request('category') }}"</strong>. Silakan coba kata kunci lain.
                    </p>
                    <div class="mt-6">
                        <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 bg-[#2563EB] text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-md">
                            Reset Pencarian
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </section>
</x-layouts.app>
