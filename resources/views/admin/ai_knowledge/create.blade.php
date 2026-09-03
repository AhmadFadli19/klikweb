@extends('admin.layouts.app')

@section('title', 'Tambah Pengetahuan AI Chatbot')
@section('header', 'Tambah Pengetahuan AI Chatbot Gemini')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-[#0F172A]">Tambah Topik Pengetahuan Baru</h2>
        <a href="{{ route('admin.ai-knowledge.index') }}" class="text-sm font-semibold text-[#475569] hover:text-[#2563EB]">&larr; Kembali ke Daftar</a>
    </div>

    <form action="{{ route('admin.ai-knowledge.store') }}" method="POST" class="bg-white p-8 rounded-2xl border border-[#E2E8F0] shadow-sm space-y-6">
        @csrf

        <div>
            <label for="topic" class="block text-sm font-bold text-[#0F172A] mb-2">Judul Topik / Kategori Pengetahuan <span class="text-rose-500">*</span></label>
            <input type="text" name="topic" id="topic" value="{{ old('topic') }}" required placeholder="Contoh: Paket Harga Website Company Profile"
                class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm">
        </div>

        <div>
            <label for="content" class="block text-sm font-bold text-[#0F172A] mb-2">Detail Pengetahuan untuk AI <span class="text-rose-500">*</span></label>
            <p class="text-xs text-[#475569] mb-2">Tuliskan informasi lengkap yang ingin Anda latih ke AI Chatbot Gemini (misal harga, fitur, syarat, kontak, jam operasional, dll).</p>
            <textarea name="content" id="content" rows="7" required placeholder="Tuliskan detail pengetahuan..."
                class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm leading-relaxed">{{ old('content') }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-6 items-center">
            <div>
                <label for="order" class="block text-sm font-bold text-[#0F172A] mb-2">Urutan Prioritas</label>
                <input type="number" name="order" id="order" value="{{ old('order', 1) }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm">
            </div>

            <div class="pt-6">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 text-[#2563EB] rounded focus:ring-[#2563EB]">
                    <span class="text-sm font-bold text-[#0F172A]">Aktifkan Pengetahuan Ini untuk AI Chatbot</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-[#E2E8F0] flex justify-end gap-3">
            <a href="{{ route('admin.ai-knowledge.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] text-sm font-bold text-[#475569] hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-bold shadow-md">Simpan Pengetahuan</button>
        </div>
    </form>
</div>
@endsection
