@extends('admin.layouts.app')

@section('title', 'Tambah Anggota Tim Developer')
@section('header', 'Tambah Profil & Biodata Developer Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-[#0F172A]">Tambah Anggota Tim</h2>
        <a href="{{ url('/admin/teams') }}" class="text-sm font-semibold text-[#475569] hover:text-[#2563EB]">&larr; Kembali ke Daftar Tim</a>
    </div>

    <form action="{{ url('/admin/teams') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-2xl border border-[#E2E8F0] shadow-sm space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="name" class="block text-sm font-bold text-[#0F172A] mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Ahmad Fadli"
                    class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm">
            </div>

            <div>
                <label for="role" class="block text-sm font-bold text-[#0F172A] mb-2">Peran / Jabatan <span class="text-rose-500">*</span></label>
                <input type="text" name="role" id="role" value="{{ old('role') }}" required placeholder="Contoh: Lead Fullstack & AI Engineer"
                    class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm">
            </div>
        </div>

        <!-- Avatar Image Upload or URL -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-4 bg-slate-50 rounded-2xl border border-slate-200">
            <div>
                <label for="avatar_file" class="block text-sm font-bold text-[#0F172A] mb-2">Upload Foto Wajah Lingkaran</label>
                <input type="file" name="avatar_file" id="avatar_file" accept="image/*"
                    class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EFF6FF] file:text-[#2563EB]">
            </div>

            <div>
                <label for="avatar" class="block text-sm font-bold text-[#0F172A] mb-2">Atau URL Foto Gambar (HTTPS)</label>
                <input type="url" name="avatar" id="avatar" value="{{ old('avatar') }}" placeholder="https://images.unsplash.com/photo-..."
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-xs">
            </div>
        </div>

        <div>
            <label for="bio" class="block text-sm font-bold text-[#0F172A] mb-2">Ringkasan Bio & Pengalaman</label>
            <textarea name="bio" id="bio" rows="3" placeholder="Tuliskan latar belakang dan pengalaman developer..."
                class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm">{{ old('bio') }}</textarea>
        </div>

        <div>
            <label for="specializations" class="block text-sm font-bold text-[#0F172A] mb-1">Keahlian Utama & Tech Stack</label>
            <p class="text-xs text-[#475569] mb-2">Pisahkan dengan tanda koma (Contoh: Laravel 12, Tailwind CSS, Google Gemini API, React)</p>
            <input type="text" name="specializations" id="specializations" value="{{ old('specializations') }}" placeholder="Laravel 12, Tailwind CSS, MySQL"
                class="w-full px-4 py-3 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm">
        </div>

        <!-- Dynamic Certificates Array Form -->
        <div class="space-y-4 p-5 bg-amber-50/70 rounded-2xl border border-amber-200" x-data="{ certs: [{title: '', year: '2024', issuer: ''}] }">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm text-amber-900 flex items-center gap-2">
                    <span>📜</span> Daftar Sertifikat & Lisensi
                </h3>
                <button type="button" @click="certs.push({title: '', year: '2024', issuer: ''})" class="text-xs font-bold bg-amber-200 text-amber-900 px-3 py-1 rounded-lg hover:bg-amber-300">
                    + Tambah Sertifikat
                </button>
            </div>

            <template x-for="(cert, index) in certs" :key="index">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-white p-3 rounded-xl border border-amber-200">
                    <input type="text" name="cert_title[]" x-model="cert.title" placeholder="Nama Sertifikat (Contoh: AWS Certified)" class="px-3 py-2 border rounded-lg text-xs">
                    <input type="text" name="cert_issuer[]" x-model="cert.issuer" placeholder="Penerbit (Contoh: Amazon Web Services)" class="px-3 py-2 border rounded-lg text-xs">
                    <div class="flex gap-2">
                        <input type="text" name="cert_year[]" x-model="cert.year" placeholder="Tahun (Contoh: 2024)" class="w-24 px-3 py-2 border rounded-lg text-xs">
                        <button type="button" @click="certs.splice(index, 1)" class="text-rose-600 text-xs font-bold px-2 py-1 bg-rose-50 rounded-lg hover:bg-rose-100">&times;</button>
                    </div>
                </div>
            </template>
        </div>

        <!-- Dynamic Projects Handled Form -->
        <div class="space-y-4 p-5 bg-blue-50/70 rounded-2xl border border-blue-200" x-data="{ projects: [{title: '', role: '', desc: ''}] }">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-sm text-[#2563EB] flex items-center gap-2">
                    <span>🚀</span> Daftar Proyek & Portofolio Yang Pernah Dibuat
                </h3>
                <button type="button" @click="projects.push({title: '', role: '', desc: ''})" class="text-xs font-bold bg-blue-200 text-[#2563EB] px-3 py-1 rounded-lg hover:bg-blue-300">
                    + Tambah Proyek
                </button>
            </div>

            <template x-for="(proj, index) in projects" :key="index">
                <div class="space-y-2 bg-white p-3 rounded-xl border border-blue-200">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" name="project_title[]" x-model="proj.title" placeholder="Nama Proyek (Contoh: Website Toko Online)" class="px-3 py-2 border rounded-lg text-xs">
                        <div class="flex gap-2">
                            <input type="text" name="project_role[]" x-model="proj.role" placeholder="Peran (Contoh: Lead Developer)" class="flex-1 px-3 py-2 border rounded-lg text-xs">
                            <button type="button" @click="projects.splice(index, 1)" class="text-rose-600 text-xs font-bold px-2 py-1 bg-rose-50 rounded-lg hover:bg-rose-100">&times;</button>
                        </div>
                    </div>
                    <input type="text" name="project_desc[]" x-model="proj.desc" placeholder="Penjelasan singkat proyek..." class="w-full px-3 py-2 border rounded-lg text-xs">
                </div>
            </template>
        </div>

        <!-- Links CV, WhatsApp, GitHub, LinkedIn -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="cv_url" class="block text-sm font-bold text-[#0F172A] mb-2">Link CV / Resume (.PDF / URL)</label>
                <input type="text" name="cv_url" id="cv_url" value="{{ old('cv_url') }}" placeholder="https://klikweb.blog/downloads/cv.pdf"
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-xs">
            </div>

            <div>
                <label for="whatsapp_number" class="block text-sm font-bold text-[#0F172A] mb-2">Nomor WhatsApp Direct</label>
                <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', '6281285244048') }}" placeholder="6281285244048"
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-xs">
            </div>

            <div>
                <label for="github_url" class="block text-sm font-bold text-[#0F172A] mb-2">Link Profil GitHub</label>
                <input type="url" name="github_url" id="github_url" value="{{ old('github_url') }}" placeholder="https://github.com/..."
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-xs">
            </div>

            <div>
                <label for="linkedin_url" class="block text-sm font-bold text-[#0F172A] mb-2">Link Profil LinkedIn</label>
                <input type="url" name="linkedin_url" id="linkedin_url" value="{{ old('linkedin_url') }}" placeholder="https://linkedin.com/in/..."
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-xs">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-6 items-center border-t border-[#E2E8F0] pt-6">
            <div>
                <label for="order" class="block text-sm font-bold text-[#0F172A] mb-2">Urutan Tampilan</label>
                <input type="number" name="order" id="order" value="{{ old('order', 1) }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-[#E2E8F0] focus:ring-2 focus:ring-[#2563EB] outline-none text-sm">
            </div>

            <div class="pt-6">
                <label class="inline-flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 text-[#2563EB] rounded focus:ring-[#2563EB]">
                    <span class="text-sm font-bold text-[#0F172A]">Tampilkan di Website</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-[#E2E8F0] flex justify-end gap-3">
            <a href="{{ url('/admin/teams') }}" class="px-5 py-2.5 rounded-xl border border-[#E2E8F0] text-sm font-bold text-[#475569] hover:bg-slate-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#2563EB] hover:bg-[#1D4ED8] text-white text-sm font-bold shadow-md">Simpan Developer</button>
        </div>
    </form>
</div>
@endsection
