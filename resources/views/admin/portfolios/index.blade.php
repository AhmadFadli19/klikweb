@extends('admin.layouts.app')

@section('title', 'Kelola Portofolio')
@section('header', 'Kelola Portofolio Website')

@section('content')
<div class="space-y-6">

    <!-- Top Toolbar: Search & Add Button -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-[#E2E8F0] shadow-sm">
        <form action="{{ route('admin.portfolios.index') }}" method="GET" class="w-full sm:w-auto flex items-center gap-3">
            <div class="relative w-full sm:w-80">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari portofolio..." class="w-full pl-10 pr-4 py-3 rounded-xl border border-[#E2E8F0] text-sm focus:ring-2 focus:ring-[#2563EB] focus:border-[#2563EB] outline-none">
                <svg class="w-5 h-5 text-slate-400 absolute left-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-[#0F172A] font-bold text-sm px-5 py-3 rounded-xl transition-all">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.portfolios.index') }}" class="text-xs text-rose-600 font-semibold hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.portfolios.create') }}" class="w-full sm:w-auto bg-[#2563EB] hover:bg-[#3B82F6] text-white font-bold text-sm px-6 py-3.5 rounded-xl shadow-lg shadow-[#2563EB]/25 hover:shadow-xl transition-all text-center flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Portofolio Baru</span>
        </a>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#0F172A]">
                <thead class="bg-slate-50 text-xs text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-6 py-4">Urutan</th>
                        <th class="px-6 py-4">Gambar</th>
                        <th class="px-6 py-4">Judul & Slug</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Klien</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-center">Aksi (Lihat/Edit/Hapus)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($portfolios as $porto)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-slate-400">
                                #{{ $porto->order }}
                            </td>
                            <td class="px-6 py-4">
                                <img src="{{ $porto->image_url }}" alt="{{ $porto->title }}" class="w-16 h-12 object-cover rounded-xl border border-[#E2E8F0] shadow-sm">
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-[#0F172A] text-base">{{ $porto->title }}</div>
                                <div class="text-xs font-mono text-slate-400 mt-0.5">/portfolio/{{ $porto->slug }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-[#EFF6FF] text-[#2563EB] px-3 py-1 rounded-lg text-xs font-semibold border border-[#BFDBFE]">
                                    {{ $porto->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-[#475569]">
                                {{ $porto->client_name ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($porto->is_featured)
                                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-3 py-1 rounded-full inline-flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Featured
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 text-xs font-medium px-3 py-1 rounded-full">Draft</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Button Lihat/Preview -->
                                    <a href="{{ route('portfolio.show', $porto->slug) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-xl border border-slate-200 transition-all" title="Buka Halaman Detail">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>Lihat</span>
                                    </a>

                                    <!-- Button Edit -->
                                    <a href="{{ route('admin.portfolios.edit', $porto->id) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#2563EB] bg-[#EFF6FF] hover:bg-[#2563EB] hover:text-white px-3 py-1.5 rounded-xl border border-[#BFDBFE] transition-all" title="Edit Portofolio">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 012.828 0l2.828 2.828a2 2 0 010 2.828l-8.485 8.485M7 17h.01"/>
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <!-- Button Hapus -->
                                    <form action="{{ route('admin.portfolios.destroy', $porto->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus portofolio ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white px-3 py-1.5 rounded-xl border border-rose-200 transition-all" title="Hapus Portofolio">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-[#475569]">
                                Belum ada data portofolio. Silakan klik "+ Tambah Portofolio Baru".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($portfolios->hasPages())
            <div class="p-4 border-t border-[#E2E8F0]">
                {{ $portfolios->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
