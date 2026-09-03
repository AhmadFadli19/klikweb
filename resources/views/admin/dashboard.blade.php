@extends('admin.layouts.app')

@section('title', 'Dashboard Overview')
@section('header', 'Dashboard Overview')

@section('content')
<div class="space-y-8">

    <!-- Stat Cards Grid -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Portfolios -->
        <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0] shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-[#EFF6FF] text-[#2563EB] flex items-center justify-center font-bold text-xl">
                📁
            </div>
            <div>
                <div class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Total Portofolio</div>
                <div class="text-2xl font-extrabold text-[#0F172A] mt-1">{{ $stats['total_portfolios'] }}</div>
            </div>
        </div>

        <!-- Featured Portfolios -->
        <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0] shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xl">
                ⭐
            </div>
            <div>
                <div class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Portofolio Unggulan</div>
                <div class="text-2xl font-extrabold text-[#0F172A] mt-1">{{ $stats['featured_portfolios'] }}</div>
            </div>
        </div>

        <!-- CMS Settings -->
        <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0] shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl">
                ⚙️
            </div>
            <div>
                <div class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Teks Konten CMS</div>
                <div class="text-2xl font-extrabold text-[#0F172A] mt-1">{{ $stats['total_settings'] }}</div>
            </div>
        </div>

        <!-- System Status -->
        <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0] shadow-sm flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl">
                🛡️
            </div>
            <div>
                <div class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Status Keamanan</div>
                <div class="text-sm font-extrabold text-emerald-600 mt-1">Sangat Aman (Protected)</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Banner -->
    <div class="bg-gradient-to-r from-[#0F172A] to-[#1E293B] text-white p-8 rounded-3xl shadow-xl flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <span class="inline-block text-xs font-bold uppercase tracking-wider bg-[#2563EB] px-3 py-1 rounded-full mb-3">Manajemen Konten Quick Access</span>
            <h3 class="text-2xl font-bold">Tambah Hasil Karya Portofolio Baru</h3>
            <p class="text-slate-300 text-sm mt-1 max-w-xl">
                Tambahkan proyek pembuatan website terbaru lengkap dengan gambar, deskripsi, dan link agar langsung tampil secara otomatis di halaman utama.
            </p>
        </div>
        <div class="flex flex-wrap gap-4 flex-shrink-0">
            <a href="{{ route('admin.portfolios.create') }}" class="bg-[#2563EB] hover:bg-[#3B82F6] text-white font-bold px-6 py-3.5 rounded-xl shadow-lg shadow-[#2563EB]/30 transition-all flex items-center gap-2">
                <span>+ Tambah Portofolio</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="bg-white/10 hover:bg-white/20 text-white font-bold px-6 py-3.5 rounded-xl transition-all border border-white/20">
                Ubah Konten CMS
            </a>
        </div>
    </div>

    <!-- Recent Portfolios Table -->
    <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#E2E8F0] flex items-center justify-between">
            <h3 class="font-bold text-lg text-[#0F172A]">Daftar Portofolio Terbaru</h3>
            <a href="{{ route('admin.portfolios.index') }}" class="text-sm font-semibold text-[#2563EB] hover:underline">Kelola Semua &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-[#0F172A]">
                <thead class="bg-slate-50 text-xs text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-6 py-4">Gambar</th>
                        <th class="px-6 py-4">Judul Proyek</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Klien</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($recent_portfolios as $porto)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-6 py-4">
                                <img src="{{ $porto->image_url }}" alt="{{ $porto->title }}" class="w-14 h-10 object-cover rounded-lg border border-[#E2E8F0]">
                            </td>
                            <td class="px-6 py-4 font-bold text-[#0F172A]">
                                {{ $porto->title }}
                            </td>
                            <td class="px-6 py-4 text-[#475569]">
                                <span class="bg-[#EFF6FF] text-[#2563EB] px-2.5 py-1 rounded-md text-xs font-semibold border border-[#BFDBFE]">
                                    {{ $porto->category }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-[#475569]">
                                {{ $porto->client_name ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($porto->is_featured)
                                    <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-1 rounded-full">Tampil (Featured)</span>
                                @else
                                    <span class="bg-slate-100 text-slate-600 text-xs font-medium px-2.5 py-1 rounded-full">Biasa</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('portfolio.show', $porto->slug) }}" target="_blank" class="text-xs text-slate-500 hover:text-[#2563EB] font-medium">Pratinjau</a>
                                <a href="{{ route('admin.portfolios.edit', $porto->id) }}" class="text-xs text-[#2563EB] font-semibold hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-[#475569]">
                                Belum ada portofolio yang dibuat. Klik tombol "+ Tambah Portofolio" di atas untuk menambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
