@extends('admin.layouts.app')

@section('title', 'Kelola Tim Developer')
@section('header', 'Kelola Tim Developer & Biodata KlikWeb')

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
            <h2 class="text-xl font-bold text-[#0F172A]">Daftar Tim Developer KlikWeb</h2>
            <p class="text-xs text-[#475569] mt-1">Kelola data profil, foto lingkaran, sertifikat keahlian, daftar proyek, dan link CV tim pengembang.</p>
        </div>
        <a href="{{ url('/admin/teams/create') }}" class="inline-flex items-center gap-2 bg-[#2563EB] hover:bg-[#1D4ED8] text-white px-5 py-2.5 rounded-xl font-bold text-sm shadow-md transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Anggota Tim
        </a>
    </div>

    <!-- Table List -->
    <div class="bg-white rounded-2xl border border-[#E2E8F0] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100/70 border-b border-[#E2E8F0] text-[11px] font-bold uppercase tracking-wider text-[#475569]">
                        <th class="py-4 px-6">Urutan</th>
                        <th class="py-4 px-6">Foto & Nama</th>
                        <th class="py-4 px-6">Peran / Jabatan</th>
                        <th class="py-4 px-6">Link CV & Kontak</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0] text-sm">
                    @forelse($members as $m)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="py-4 px-6 font-bold text-[#2563EB]">#{{ $m->order }}</td>
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-full p-0.5 bg-gradient-to-tr from-[#2563EB] to-sky-400 flex-shrink-0">
                                        <img src="{{ $m->avatar_url }}" alt="{{ $m->name }}" class="w-full h-full object-cover rounded-full border border-white">
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-[#0F172A]">{{ $m->name }}</h4>
                                        <a href="{{ route('team.show', $m->slug) }}" target="_blank" class="text-[11px] font-semibold text-[#2563EB] hover:underline">
                                            Lihat Halaman Detail &rarr;
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-block text-xs font-bold text-[#2563EB] bg-[#EFF6FF] px-2.5 py-1 rounded-full border border-[#BFDBFE]">
                                    {{ $m->role }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-[#475569] space-y-1">
                                @if($m->cv_url)
                                    <div>📄 <a href="{{ $m->cv_url }}" target="_blank" class="text-emerald-600 font-bold hover:underline">File CV Available</a></div>
                                @endif
                                @if($m->whatsapp_number)
                                    <div>📱 WA: {{ $m->whatsapp_number }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($m->is_active)
                                    <span class="inline-block bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-emerald-300">Aktif</span>
                                @else
                                    <span class="inline-block bg-slate-100 text-slate-500 text-xs font-bold px-2.5 py-0.5 rounded-full">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right space-x-2">
                                <a href="{{ url('/admin/teams/' . $m->id . '/edit') }}" class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 px-3 py-1.5 rounded-lg border border-amber-200 transition-all">
                                    Edit
                                </a>
                                <form action="{{ url('/admin/teams/' . $m->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus anggota tim ini?')">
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
                            <td colspan="6" class="py-12 text-center text-[#475569]">
                                Belum ada anggota tim developer. Klik tombol di atas untuk menambah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
