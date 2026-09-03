@extends('admin.layouts.app')

@section('title', 'Pengaturan Konten CMS')
@section('header', 'Pengaturan Konten Landing Page (CMS)')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-sm p-8">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
            @csrf

            <!-- Hero Section Settings -->
            <div class="space-y-4">
                <h3 class="text-lg font-bold text-[#0F172A] pb-3 border-b border-[#E2E8F0] flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#2563EB]"></span>
                    Konten Hero / Header Utaman
                </h3>

                <div>
                    <label for="hero_badge" class="block text-sm font-bold text-[#0F172A] mb-2">Teks Badge / Tagline Atas</label>
                    <input type="text" name="hero_badge" id="hero_badge" value="{{ old('hero_badge', $settings['hero_badge'] ?? 'Jasa Pembuatan Website Profesional & Terpercaya') }}"
                        class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                </div>

                <div>
                    <label for="hero_title" class="block text-sm font-bold text-[#0F172A] mb-2">Judul Utama (Hero Heading)</label>
                    <input type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $settings['hero_title'] ?? 'Solusi Website Modern untuk Mendorong Pertumbuhan Bisnis Anda') }}"
                        class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                </div>

                <div>
                    <label for="hero_description" class="block text-sm font-bold text-[#0F172A] mb-2">Deskripsi Hero Subheading</label>
                    <textarea name="hero_description" id="hero_description" rows="3"
                        class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">{{ old('hero_description', $settings['hero_description'] ?? 'Kami membantu bisnis, perusahaan, dan UMKM memiliki website berkinerja tinggi, responsif, elegan, serta siap pakai.') }}</textarea>
                </div>
            </div>

            <!-- About Section Settings -->
            <div class="space-y-4 pt-4">
                <h3 class="text-lg font-bold text-[#0F172A] pb-3 border-b border-[#E2E8F0] flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-[#2563EB]"></span>
                    Konten Section Tentangan Kami (About)
                </h3>

                <div>
                    <label for="about_title" class="block text-sm font-bold text-[#0F172A] mb-2">Judul Section Tentangan Kami</label>
                    <input type="text" name="about_title" id="about_title" value="{{ old('about_title', $settings['about_title'] ?? 'Membangun Kehadiran Digital yang Kuat & Berdampak') }}"
                        class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                </div>
            </div>

            <!-- Contact & Social Settings -->
            <div class="space-y-4 pt-4">
                <h3 class="text-lg font-bold text-[#0F172A] pb-3 border-b border-[#E2E8F0] flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span>
                    Kontak & WhatsApp Fast Response
                </h3>

                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label for="whatsapp_number" class="block text-sm font-bold text-[#0F172A] mb-2">Nomor WhatsApp (Gunakan Format 62...)</label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '6281234567890') }}" placeholder="6281234567890"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                    </div>

                    <div>
                        <label for="contact_email" class="block text-sm font-bold text-[#0F172A] mb-2">Email Kontak Publik</label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? 'halo@klikweb.id') }}" placeholder="halo@klikweb.id"
                            class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none text-sm transition-all">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-6 flex items-center justify-end border-t border-[#E2E8F0]">
                <button type="submit" class="bg-[#2563EB] hover:bg-[#3B82F6] text-white font-bold px-8 py-3.5 rounded-xl shadow-lg shadow-[#2563EB]/25 transition-all">
                    Simpan Semua Perubahan CMS
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
