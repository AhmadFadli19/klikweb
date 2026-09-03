@extends('admin.layouts.app')

@section('title', 'Pengetahuan AI Chatbot')
@section('header', 'Kelola Pengetahuan AI Chatbot Gemini')

@section('content')
<div class="space-y-6">

    <!-- Flash Message -->
    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-800 p-4 rounded-xl border border-emerald-200 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <span class="text-xl">✅</span>
                <span class="font-medium text-sm">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg">&times;</button>
        </div>
    @endif

    <!-- Header & Action Button -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0] shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#0F172A]">Knowledge Base AI Chatbot</h2>
            <p class="text-xs text-[#475569] mt-1">Data dan informasi di bawah ini dibaca otomatis oleh AI Gemini untuk menjawab pertanyaan calon klien di website.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.ai-knowledge.import-form') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-bold text-sm shadow-md transition-all">
                <span>📊</span>
                <span>Import Excel / CSV</span>
            </a>
            <a href="{{ route('admin.ai-knowledge.create') }}" class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#1D4ED8] text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Topik AI Baru
            </a>
        </div>
    </div>

    <!-- Table List -->
    <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/70 border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#475569]">
                        <th class="py-4 px-6">Urutan</th>
                        <th class="py-4 px-6">Topik / Kategori</th>
                        <th class="py-4 px-6">Detail Pengetahuan</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-sm">
                    @forelse($knowledges as $k)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-6 font-bold text-[#2563EB]">#{{ $k->order }}</td>
                            <td class="py-4 px-6 font-bold text-[#0F172A]">{{ $k->topic }}</td>
                            <td class="py-4 px-6 text-[#475569] max-w-md truncate">{{ Str::limit($k->content, 100) }}</td>
                            <td class="py-4 px-6">
                                @if($k->is_active)
                                    <span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-emerald-300">Aktif</span>
                                @else
                                    <span class="inline-block bg-slate-100 text-slate-500 text-xs font-bold px-2.5 py-0.5 rounded-full">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="{{ route('admin.ai-knowledge.edit', $k->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg border border-amber-200 transition-all">
                                    Edit
                                </a>
                                <form action="{{ route('admin.ai-knowledge.destroy', $k->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus pengetahuan AI ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg border border-rose-200 transition-all">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-[#475569]">
                                Belum ada data pengetahuan AI. Klik tombol di atas untuk membuat baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
