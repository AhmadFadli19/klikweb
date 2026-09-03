@extends('admin.layouts.app')

@section('title', 'Import Data Excel AI Chatbot')
@section('header', 'Import Data Pengetahuan AI dari File Excel / CSV')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-[#0F172A]">Import Data Excel / CSV</h2>
        <a href="{{ route('admin.ai-knowledge.index') }}" class="text-sm font-semibold text-[#475569] hover:text-[#2563EB]">&larr; Kembali ke Daftar</a>
    </div>

    <!-- Instructions Card -->
    <div class="bg-blue-50/80 p-6 rounded-2xl border border-blue-200 text-[#0F172A] space-y-3 text-sm">
        <h3 class="font-bold text-base text-[#2563EB] flex items-center gap-2">
            <span>📊</span> Petunjuk Format File Excel / CSV
        </h3>
        <p>File yang di-upload harus berformat <strong>.csv</strong> atau <strong>.xlsx</strong> dengan struktur 2 kolom berikut:</p>
        <ul class="list-disc pl-5 space-y-1 text-slate-700">
            <li><strong>Kolom 1:</strong> Judul Topik / Pertanyaan (Contoh: <em>Alamat Kantor KlikWeb</em>)</li>
            <li><strong>Kolom 2:</strong> Detail Pengetahuan / Jawaban (Contoh: <em>Jl. Kebon Bawang III No. 40, Tanjung Priok, Jakarta Utara</em>)</li>
        </ul>
        <div class="pt-2">
            <a href="data:text/csv;charset=utf-8,Topik%2CContent%0AAlamat%20Kantor%2CJl.%20Kebon%20Bawang%20III%20No.%2040%20Tanjung%20Priok%0APaket%20Harga%2CMulai%20Rp%201.500.000" download="template_pengetahuan_ai_klikweb.csv" class="inline-flex items-center gap-2 text-xs font-bold bg-white text-[#2563EB] px-4 py-2 rounded-xl border border-blue-300 shadow-sm hover:bg-blue-100 transition-all">
                📥 Download Contoh Template CSV
            </a>
        </div>
    </div>

    <!-- Upload Form -->
    <form action="{{ route('admin.ai-knowledge.import') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl border border-[#E2E8F0] shadow-sm space-y-6">
        @csrf

        <div>
            <label for="file" class="block text-sm font-bold text-[#0F172A] mb-2">Pilih File Excel / CSV (.xlsx, .xls, .csv) <span class="text-rose-500">*</span></label>
            <input type="file" name="file" id="file" required accept=".csv,.xlsx,.xls,.txt"
                class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#EFF6FF] file:text-[#2563EB] hover:file:bg-blue-100 transition-all">
            @error('file')
                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-4 border-t border-[#E2E8F0] flex justify-end gap-3">
            <a href="{{ route('admin.ai-knowledge.index') }}" class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] text-sm font-bold text-[#475569] hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-md inline-flex items-center gap-2">
                <span>⚡ Upload & Import ke AI</span>
            </button>
        </div>
    </form>
</div>
@endsection
