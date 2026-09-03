@extends('admin.layouts.app')

@section('title', 'Edit Portofolio')
@section('header', 'Edit Portofolio Website')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('admin.portfolios.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#475569] hover:text-[#0F172A] bg-white px-4 py-2.5 rounded-xl border border-[#E2E8F0] shadow-sm transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Portofolio</span>
        </a>

        <a href="{{ route('portfolio.show', $portfolio->slug) }}" target="_blank" class="inline-flex items-center gap-2 text-xs font-bold text-[#2563EB] bg-[#EFF6FF] hover:bg-[#2563EB] hover:text-white px-4 py-2.5 rounded-xl border border-[#BFDBFE] transition-all shadow-sm">
            <span>Pratinjau Halaman Detail</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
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
        <form action="{{ route('admin.portfolios.update', $portfolio->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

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
                        <input type="text" name="title" id="title" value="{{ old('title', $portfolio->title) }}" required placeholder="Contoh: E-Commerce Store Toko Maju"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all @error('title') border-rose-500 @enderror">
                        @error('title')
                            <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Kategori Proyek <span class="text-rose-500">*</span></label>
                        <input type="text" name="category" id="category" value="{{ old('category', $portfolio->category) }}" required placeholder="Contoh: E-Commerce, Corporate, SaaS"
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
                        <input type="text" name="client_name" id="client_name" value="{{ old('client_name', $portfolio->client_name) }}" placeholder="Contoh: PT Toko Maju Jaya"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                    </div>

                    <div>
                        <label for="technologies" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Teknologi Digunakan (Opsional)</label>
                        <input type="text" name="technologies" id="technologies" value="{{ old('technologies', $portfolio->technologies) }}" placeholder="Contoh: Laravel 12, Tailwind CSS, Alpine.js, MySQL"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Bisa diaktifkan (isi teknologi dipisah koma) atau di-offkan (kosongkan jika tidak ingin ditampilkan).</p>
                    </div>
                </div>

                <!-- URL & Order Row -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="url" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Link Live Website / URL (Opsional)</label>
                        <input type="url" name="url" id="url" value="{{ old('url', $portfolio->url) }}" placeholder="https://klikweb.id"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                        <p class="text-[11px] text-slate-500 mt-1 font-medium">Bisa diaktifkan (isi URL website live) atau di-offkan (kosongkan jika tidak ada link live).</p>
                    </div>

                    <div>
                        <label for="order" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Urutan Tampilan (Angka)</label>
                        <input type="number" name="order" id="order" value="{{ old('order', $portfolio->order) }}" min="0" placeholder="1"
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

                <!-- Cover Image -->
                <div>
                    <label for="image" class="block text-xs font-bold uppercase tracking-wider text-[#0F172A] mb-2">Gambar Sampul Utama (Cover)</label>

                    @if($portfolio->image)
                        <div class="mb-4 flex items-center gap-4 p-3 bg-slate-50 border border-[#E2E8F0] rounded-2xl">
                            <img src="{{ $portfolio->image_url }}" alt="Cover Image" class="w-24 h-16 object-cover rounded-xl border border-[#E2E8F0] shadow-sm">
                            <div class="text-xs text-[#475569]">
                                <span class="font-bold text-[#0F172A] block">Gambar Sampul Aktif</span>
                                File: {{ basename($portfolio->image) }}
                            </div>
                        </div>
                    @endif

                    <div class="p-4 rounded-2xl border-2 border-dashed border-[#E2E8F0] hover:border-[#2563EB] bg-slate-50 transition-all">
                        <input type="file" name="image" id="image" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                            class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EFF6FF] file:text-[#2563EB] hover:file:bg-[#BFDBFE]">
                        <span class="text-xs text-slate-400 mt-1 block font-medium">Biarkan kosong jika tidak ingin mengganti foto sampul utama.</span>
                    </div>
                </div>

                <!-- Interactive Multi-Photo Gallery Reorder & Live Preview Grid -->
                <div x-data="{
                    photos: {{ json_encode(array_map(function($p) { return ['path' => $p, 'url' => asset($p), 'remove' => false]; }, $portfolio->gallery ?? [])) }},
                    newPreviews: [],

                    moveLeft(idx) {
                        if (idx > 0) {
                            const temp = this.photos[idx];
                            this.photos[idx] = this.photos[idx - 1];
                            this.photos[idx - 1] = temp;
                        }
                    },

                    moveRight(idx) {
                        if (idx < this.photos.length - 1) {
                            const temp = this.photos[idx];
                            this.photos[idx] = this.photos[idx + 1];
                            this.photos[idx + 1] = temp;
                        }
                    },

                    toggleRemove(idx) {
                        this.photos[idx].remove = !this.photos[idx].remove;
                    },

                    handleNewFiles(e) {
                        const files = Array.from(e.target.files);
                        files.forEach(file => {
                            this.newPreviews.push({
                                file: file,
                                url: URL.createObjectURL(file),
                                name: file.name
                            });
                        });
                    },

                    removeNewPreview(idx) {
                        this.newPreviews.splice(idx, 1);
                    }
                }">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#0F172A]">
                            Galeri Slide Foto (Bisa Geser Order ← → & Langsung Preview Foto Baru)
                        </label>
                        <span class="text-xs font-semibold text-[#2563EB] bg-[#EFF6FF] px-2.5 py-0.5 rounded-md border border-[#BFDBFE]">
                            Klik ← / → Untuk Menukar Urutan #1 #2
                        </span>
                    </div>

                    <div class="p-4 bg-slate-50 border border-[#E2E8F0] rounded-3xl space-y-4">
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">

                            <!-- Existing Photos with Reorder Controls and Delete Toggle -->
                            <template x-for="(item, index) in photos" :key="item.path">
                                <div class="relative bg-white p-2.5 rounded-2xl border transition-all flex flex-col justify-between group"
                                    :class="item.remove ? 'opacity-40 border-rose-300 bg-rose-50/50' : 'border-[#E2E8F0] shadow-sm hover:shadow-md'">

                                    <input type="hidden" name="gallery_order[]" :value="item.path">
                                    <template x-if="item.remove">
                                        <input type="hidden" name="remove_gallery[]" :value="item.path">
                                    </template>

                                    <div>
                                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 mb-2 relative">
                                            <img :src="item.url" alt="Slide" class="w-full h-full object-cover">

                                            <!-- Order Badge (#1, #2, etc.) -->
                                            <span class="absolute top-2 left-2 bg-black/75 text-white text-[11px] font-bold px-2 py-0.5 rounded-full backdrop-blur-sm shadow-md"
                                                x-text="'#' + (index + 1)">
                                            </span>

                                            <!-- Status Overlay if marked for deletion -->
                                            <template x-if="item.remove">
                                                <div class="absolute inset-0 bg-rose-900/60 flex items-center justify-center text-white text-xs font-bold uppercase tracking-wider">
                                                    Akan Dihapus
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <div class="space-y-2 pt-1">
                                        <!-- Reorder Controls (Geser Left / Right) -->
                                        <div class="flex items-center justify-between gap-1">
                                            <button type="button" @click="moveLeft(index)" :disabled="index === 0"
                                                class="flex-1 py-1 bg-slate-100 hover:bg-[#2563EB] hover:text-white text-slate-700 disabled:opacity-30 disabled:hover:bg-slate-100 disabled:hover:text-slate-700 rounded-lg text-xs font-bold transition-all flex items-center justify-center" title="Geser Kiri (#1 &#8592; #2)">
                                                &#8592;
                                            </button>
                                            <span class="text-[10px] font-bold text-slate-400">Tukar</span>
                                            <button type="button" @click="moveRight(index)" :disabled="index === photos.length - 1"
                                                class="flex-1 py-1 bg-slate-100 hover:bg-[#2563EB] hover:text-white text-slate-700 disabled:opacity-30 disabled:hover:bg-slate-100 disabled:hover:text-slate-700 rounded-lg text-xs font-bold transition-all flex items-center justify-center" title="Geser Kanan (#1 &#8594; #2)">
                                                &#8594;
                                            </button>
                                        </div>

                                        <!-- Toggle Delete Button -->
                                        <button type="button" @click="toggleRemove(index)"
                                            :class="item.remove ? 'bg-slate-200 text-slate-700' : 'bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 border border-rose-200'"
                                            class="w-full py-1.5 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1">
                                            <span x-text="item.remove ? 'Batal Hapus' : 'Hapus Foto'"></span>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <!-- Live Previews of Newly Selected Photos (Sebelum di-save) -->
                            <template x-for="(np, npIdx) in newPreviews" :key="npIdx">
                                <div class="relative bg-emerald-50/60 p-2.5 rounded-2xl border-2 border-emerald-300 shadow-sm flex flex-col justify-between">
                                    <div>
                                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 mb-2 relative">
                                            <img :src="np.url" alt="Preview Baru" class="w-full h-full object-cover">
                                            <span class="absolute top-2 left-2 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-md">
                                                [BARU]
                                            </span>
                                        </div>
                                        <p class="text-[10px] font-medium text-slate-500 truncate" x-text="np.name"></p>
                                    </div>

                                    <button type="button" @click="removeNewPreview(npIdx)" class="w-full py-1.5 mt-2 bg-slate-200 hover:bg-rose-500 hover:text-white text-slate-700 rounded-xl text-xs font-bold transition-all">
                                        Batal Tambah
                                    </button>
                                </div>
                            </template>

                            <!-- Add New Photos Dropzone Card -->
                            <div class="relative aspect-[4/3] min-h-[140px] rounded-2xl border-2 border-dashed border-[#2563EB] bg-[#EFF6FF] hover:bg-[#BFDBFE]/40 transition-all flex flex-col items-center justify-center p-3 text-center cursor-pointer group">
                                <input type="file" name="gallery[]" multiple accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml"
                                    @change="handleNewFiles($event)"
                                    class="absolute inset-0 opacity-0 cursor-pointer w-full h-full z-20">
                                <div class="w-10 h-10 rounded-full bg-[#2563EB] text-white flex items-center justify-center font-bold text-lg mb-1 shadow-md shadow-[#2563EB]/30 group-hover:scale-110 transition-transform">
                                    +
                                </div>
                                <span class="text-xs font-bold text-[#2563EB]">Tambah Foto</span>
                                <span class="text-[10px] text-[#475569] font-medium mt-0.5">Langsung Preview</span>
                            </div>

                        </div>
                    </div>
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
                        class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">{{ old('short_description', $portfolio->short_description) }}</textarea>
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
                        class="w-full px-4 py-3 rounded-2xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all font-mono leading-relaxed">{{ old('description', $portfolio->description) }}</textarea>
                </div>
            </div>

            <!-- Section 4: Settings -->
            <div class="bg-[#EFF6FF] p-4 rounded-2xl border border-[#BFDBFE] flex items-center gap-3">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $portfolio->is_featured) ? 'checked' : '' }}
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Perbarui Portofolio</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
