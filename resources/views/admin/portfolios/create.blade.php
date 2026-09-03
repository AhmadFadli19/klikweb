@extends('admin.layouts.app')

@section('title', 'Tambah Portofolio Baru')
@section('header', 'Tambah Portofolio Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.portfolios.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#475569] hover:text-[#0F172A] bg-white px-4 py-2.5 rounded-xl border border-[#E2E8F0] shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Portofolio</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-sm p-6 sm:p-8" x-data="{
        insertSnippet(snippet) {
            const textarea = document.getElementById('description');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const text = textarea.value;
            textarea.value = text.substring(0, start) + snippet + text.substring(end);
            textarea.focus();
            textarea.selectionStart = textarea.selectionEnd = start + snippet.length;
        }
    }">
        <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- Section 1: Information -->
            <div class="space-y-6">
                <h3 class="text-base font-extrabold text-[#0F172A] pb-3 border-b border-[#E2E8F0] flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#2563EB]"></span>
                    Informasi Utama Proyek
                </h3>

                <!-- Title & Category Row -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Judul Portofolio <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="Contoh: E-Commerce Store Toko Maju"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all @error('title') border-rose-500 @enderror">
                        @error('title')
                            <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Kategori Proyek <span class="text-rose-500">*</span></label>
                        <input type="text" name="category" id="category" value="{{ old('category', 'Company Profile') }}" required placeholder="Contoh: E-Commerce, Corporate, SaaS"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all @error('category') border-rose-500 @enderror">
                        @error('category')
                            <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Client & Tech Stack Row -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="client_name" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Nama Klien / Perusahaan</label>
                        <input type="text" name="client_name" id="client_name" value="{{ old('client_name') }}" placeholder="Contoh: PT Toko Maju Jaya"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                    </div>

                    <div>
                        <label for="technologies" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Teknologi Digunakan (Opsional)</label>
                        <input type="text" name="technologies" id="technologies" value="{{ old('technologies') }}" placeholder="Contoh: Laravel 12, Tailwind CSS, Alpine.js, MySQL"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Bisa diaktifkan (isi teknologi dipisah koma) atau di-offkan (kosongkan jika tidak ingin ditampilkan).</p>
                    </div>
                </div>

                <!-- URL & Order Row -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="url" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Link Live Website / URL (Opsional)</label>
                        <input type="url" name="url" id="url" value="{{ old('url') }}" placeholder="https://klikweb.id"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Bisa diaktifkan (isi URL website live) atau di-offkan (kosongkan jika tidak ada link live).</p>
                    </div>

                    <div>
                        <label for="order" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Urutan Tampilan (Angka)</label>
                        <input type="number" name="order" id="order" value="{{ old('order', 1) }}" min="0" placeholder="1"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                    </div>
                </div>
            </div>

            <!-- Section 2: Media / Cover & Multi-Photo Gallery Grid -->
            <div class="space-y-6 pt-4 border-t border-[#E2E8F0]">
                <h3 class="text-base font-extrabold text-[#0F172A] pb-3 border-b border-[#E2E8F0] flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                    Gambar Sampul & Galeri Slide Foto 📸
                </h3>

                <!-- Cover Image Upload -->
                <div>
                    <label for="image" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Gambar Sampul Utama (Cover)</label>
                    <div class="p-4 rounded-2xl border-2 border-dashed border-[#E2E8F0] hover:border-[#2563EB] bg-slate-50 transition-all">
                        <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EFF6FF] file:text-[#2563EB] hover:file:bg-[#BFDBFE]">
                    </div>
                    @error('image')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Multi-Photo Gallery Upload Box with Instant Previews -->
                <div x-data="{
                    newPreviews: [],
                    handleNewFiles(e) {
                        const files = Array.from(e.target.files);
                        files.forEach(file => {
                            this.newPreviews.push({
                                url: URL.createObjectURL(file),
                                name: file.name
                            });
                        });
                    },
                    removePreview(idx) {
                        this.newPreviews.splice(idx, 1);
                    }
                }">
                    <label for="gallery" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">
                        Foto-Foto Slide Galeri (Langsung Preview Saat Dipilih)
                    </label>

                    <div class="p-6 rounded-3xl border-2 border-dashed border-[#BFDBFE] hover:border-[#2563EB] bg-[#EFF6FF]/60 transition-all flex flex-col items-center justify-center text-center relative group">
                        <input type="file" name="gallery[]" id="gallery" multiple accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                            @change="handleNewFiles($event)"
                            class="absolute inset-0 opacity-0 cursor-pointer w-full h-full z-20">
                        <div class="w-12 h-12 rounded-full bg-[#2563EB] text-white flex items-center justify-center font-bold text-xl mb-2 shadow-lg shadow-[#2563EB]/30 group-hover:scale-110 transition-transform">
                            📸
                        </div>
                        <span class="text-sm font-bold text-[#0F172A]">Klik atau Tarik Foto-Foto Galeri ke Sini</span>
                        <span class="text-xs text-[#2563EB] font-semibold mt-1">Tahan tombol CTRL (atau Command) untuk memilih banyak foto sekaligus</span>
                    </div>

                    <!-- Instant Previews Grid -->
                    <template x-if="newPreviews.length > 0">
                        <div class="mt-4 p-4 bg-slate-50 border border-[#E2E8F0] rounded-3xl">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-[#2563EB] mb-3">
                                Pratinjau Foto Galeri Terpilih (<span x-text="newPreviews.length"></span> Foto)
                            </h4>
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                <template x-for="(np, npIdx) in newPreviews" :key="npIdx">
                                    <div class="relative bg-white p-2.5 rounded-2xl border border-emerald-300 shadow-sm flex flex-col justify-between">
                                        <div>
                                            <div class="aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 mb-2 relative">
                                                <img :src="np.url" alt="Preview Baru" class="w-full h-full object-cover">
                                                <span class="absolute top-2 left-2 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-md"
                                                    x-text="'#' + (npIdx + 1)">
                                                </span>
                                            </div>
                                            <p class="text-[10px] font-medium text-slate-500 truncate" x-text="np.name"></p>
                                        </div>
                                        <button type="button" @click="removePreview(npIdx)" class="w-full py-1.5 mt-2 bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 border border-rose-200 rounded-xl text-xs font-bold transition-all">
                                            Batal Foto Ini
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Section 3: Rich HTML Format Description -->
            <div class="space-y-6 pt-4 border-t border-[#E2E8F0]">
                <h3 class="text-base font-extrabold text-[#0F172A] pb-3 border-b border-[#E2E8F0] flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                    Penjelasan & Fitur Utama Proyek (Dukungan Tag HTML)
                </h3>

                <!-- Short Description -->
                <div>
                    <label for="short_description" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Ringkasan Singkat (Tampil pada Card Frontend)</label>
                    <textarea name="short_description" id="short_description" rows="2" placeholder="Ringkasan 1-2 kalimat mengenai proyek ini..."
                        class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">{{ old('short_description') }}</textarea>
                </div>

                <!-- Rich Format Content & HTML Toolbar -->
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A]">
                            Penjelasan Lengkap (HTML Tags: &lt;h1&gt;, &lt;h2&gt;, &lt;h3&gt;, &lt;ul&gt;, &lt;blockquote&gt;, Catatan)
                        </label>

                        <!-- HTML Quick Insert Toolbar -->
                        <div class="flex flex-wrap items-center gap-1 bg-slate-100 p-1.5 rounded-2xl border border-[#E2E8F0]">
                            <button type="button" @click="insertSnippet('<h1>Judul Utama</h1>\n')" class="text-xs font-bold px-2.5 py-1 bg-white hover:bg-[#2563EB] hover:text-white text-[#0F172A] rounded-lg border border-[#E2E8F0] transition-all" title="Tambah Tag H1">
                                H1
                            </button>
                            <button type="button" @click="insertSnippet('<h2>Judul Sekunder</h2>\n')" class="text-xs font-bold px-2.5 py-1 bg-white hover:bg-[#2563EB] hover:text-white text-[#0F172A] rounded-lg border border-[#E2E8F0] transition-all" title="Tambah Tag H2">
                                H2
                            </button>
                            <button type="button" @click="insertSnippet('<h3>✨ Sub-Judul Fitur</h3>\n')" class="text-xs font-bold px-2.5 py-1 bg-white hover:bg-[#2563EB] hover:text-white text-[#2563EB] rounded-lg border border-[#E2E8F0] transition-all" title="Tambah Tag H3">
                                H3
                            </button>
                            <button type="button" @click="insertSnippet('<strong>Teks Tebal</strong>')" class="text-xs font-bold px-2.5 py-1 bg-white hover:bg-slate-200 text-[#0F172A] rounded-lg border border-[#E2E8F0] transition-all">
                                <strong>B</strong>
                            </button>
                            <button type="button" @click="insertSnippet('<mark>Teks Sorotan</mark>')" class="text-xs font-bold px-2.5 py-1 bg-yellow-100 hover:bg-yellow-200 text-yellow-900 rounded-lg border border-yellow-300 transition-all">
                                Mark
                            </button>
                            <button type="button" @click="insertSnippet('\n<ul class=\'list-disc pl-5 space-y-2 my-4\'>\n  <li>Poin Fitur 1</li>\n  <li>Poin Fitur 2</li>\n</ul>\n')" class="text-xs font-bold px-2.5 py-1 bg-white hover:bg-slate-200 text-[#0F172A] rounded-lg border border-[#E2E8F0] transition-all">
                                • List
                            </button>
                            <button type="button" @click="insertSnippet('\n<div class=\'bg-blue-50 p-4 border-l-4 border-[#2563EB] rounded-r-xl my-4 text-[#0F172A]\'>\n 📌 <strong>Catatan Penting:</strong> Tulis informasi atau komentar di sini.\n</div>\n')" class="text-xs font-bold px-2.5 py-1 bg-blue-50 hover:bg-blue-100 text-[#2563EB] rounded-lg border border-[#BFDBFE] transition-all">
                                + Box Catatan
                            </button>
                            <button type="button" @click="insertSnippet('\n<blockquote class=\'border-l-4 border-emerald-500 bg-emerald-50 p-4 rounded-r-xl italic my-4\'>\n &ldquo;Testimoni atau kutipan klien...&rdquo;\n</blockquote>\n')" class="text-xs font-bold px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-lg border border-emerald-200 transition-all">
                                + Quote
                            </button>
                        </div>
                    </div>

                    <textarea name="description" id="description" rows="10" placeholder="Tuliskan teks dengan format tag HTML lengkap seperti <h1>, <h2>, <h3>, <p>, <ul>, <li>, <blockquote>, dll..."
                        class="w-full px-4 py-3 rounded-2xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all font-mono leading-relaxed">{{ old('description') }}</textarea>
                </div>
            </div>

            <!-- Section 4: Settings -->
            <div class="bg-[#EFF6FF] p-4 rounded-2xl border border-[#BFDBFE] flex items-center gap-3">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', '1') == '1' ? 'checked' : '' }}
                    class="w-5 h-5 text-[#2563EB] rounded border-slate-300 focus:ring-[#2563EB]">
                <label for="is_featured" class="text-sm font-bold text-[#0F172A] cursor-pointer">
                    Tampilkan di Halaman Utama (Featured on Landing Page)
                </label>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 flex flex-wrap items-center justify-end gap-4 border-t border-[#E2E8F0]">
                <a href="{{ route('admin.portfolios.index') }}" class="px-6 py-3 rounded-xl border border-[#E2E8F0] font-semibold text-sm text-[#475569] hover:bg-slate-50 transition-all">
                    Batal
                </a>
                <button type="submit" class="bg-[#2563EB] hover:bg-[#3B82F6] text-white font-bold px-8 py-3.5 rounded-xl shadow-lg shadow-[#2563EB]/25 hover:shadow-xl transition-all duration-300 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Simpan Portofolio</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
