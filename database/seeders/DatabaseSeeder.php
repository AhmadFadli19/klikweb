<?php

namespace Database\Seeders;

use App\Models\AiKnowledge;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User
        User::updateOrCreate(
            ['email' => 'admin@klikweb.com'],
            [
                'name' => 'Administrator KlikWeb',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        // 2. Create Sample Portfolios with Multi-Image Gallery & Rich HTML Descriptions
        $portfolios = [
            [
                'title' => 'Website Corporate E-Commerce Store',
                'slug' => 'website-corporate-ecommerce-store',
                'category' => 'E-Commerce & Retail',
                'client_name' => 'PT Toko Maju Jaya',
                'short_description' => 'Platform toko online modern dengan integrasi payment gateway dan performa kecepatan tinggi.',
                'description' => '<p class="text-[#475569] text-base leading-relaxed">Proyek ini dirancang khusus untuk meningkatkan penjualan retail dengan antarmuka yang ramah pengguna, pencarian produk kilat, integrasi sistem pembayaran otomatis, dan analitik penjualan realtime.</p>

<h3>✨ Fitur Utama & Keunggulan Proyek</h3>
<ul class="list-disc pl-5 space-y-2 text-[#475569] my-4">
    <li><strong>Optimasi Performa 90%+:</strong> Memuat halaman kurang dari 1.2 detik dengan struktur kode ringan dan lazy loading.</li>
    <li><strong>Katalog Produk Interaktif:</strong> Filter pencarian instan berdasarkan kategori, harga, dan rating.</li>
    <li><strong>Payment Gateway Otomatis:</strong> Menerima transfer bank, e-wallet, dan QRIS secara instan.</li>
    <li><strong>Desain Responsif 100%:</strong> Tampilan sempurna di semua ukuran smartphone, tablet, dan desktop.</li>
</ul>

<div class="bg-blue-50 p-5 border-l-4 border-[#2563EB] rounded-r-2xl my-6 text-[#0F172A]">
    📌 <strong>Hasil Pertumbuhan Klien:</strong> Setelah menggunakan website baru ini, konversi penjualan online PT Toko Maju Jaya meningkat sebesar 45% dalam 2 bulan pertama.
</div>',
                'image' => 'images/compro/porto1.webp',
                'gallery' => ['images/compro/porto1.webp', 'images/compro/porto2.webp', 'images/compro/porto3.webp'],
                'url' => 'https://klikweb.id',
                'technologies' => 'Laravel 12, Tailwind CSS, Alpine.js, MySQL',
                'is_featured' => true,
                'order' => 1,
            ],
            [
                'title' => 'Portal Layanan Jasa & Financial Advisory',
                'slug' => 'portal-layanan-jasa-financial-advisory',
                'category' => 'Financial Services',
                'client_name' => 'Konsultan Keuangan Utama',
                'short_description' => 'Website profil perusahaan profesional untuk kantor konsultan bisnis dan keuangan.',
                'description' => '<p class="text-[#475569] text-base leading-relaxed">Website ini mengedepankan kesan kredibel dan terpercaya melalui tata letak yang bersih, kalkulasi estimasi biaya interaktif, sistem booking konsultasi online, serta proteksi keamanan data tingkat tinggi.</p>

<h3>✨ Fitur Utama & Keunggulan Proyek</h3>
<ul class="list-disc pl-5 space-y-2 text-[#475569] my-4">
    <li><strong>Kalkulator Simulasi Biaya:</strong> Memudahkan klien menghitung estimasi biaya konsultasi secara mandiri.</li>
    <li><strong>Booking Jadwal Konsultasi Online:</strong> Terhubung otomatis dengan Google Calendar tim konsultan.</li>
    <li><strong>Keamanan & SEO Tinggi:</strong> Dilengkapi proteksi enkripsi SSL dan struktur meta SEO Google.</li>
</ul>

<div class="bg-emerald-50 p-5 border-l-4 border-emerald-500 rounded-r-2xl my-6 text-[#0F172A]">
    📌 <strong>Fitur Keamanan Tinggi:</strong> Proteksi formulir prospek dengan enkripsi data dan validasi ketat anti-spam.
</div>',
                'image' => 'images/compro/porto2.webp',
                'gallery' => ['images/compro/porto2.webp', 'images/compro/porto3.webp', 'images/compro/porto1.webp'],
                'url' => 'https://klikweb.id',
                'technologies' => 'Laravel, Blade, Tailwind CSS',
                'is_featured' => true,
                'order' => 2,
            ],
            [
                'title' => 'Platform Landing Page Modern SaaS & App',
                'slug' => 'platform-landing-page-modern-saas-app',
                'category' => 'Technology & Startup',
                'client_name' => 'KlikTech Solutions',
                'short_description' => 'Landing page berkonversi tinggi dengan animasi mikro interaktif dan responsive layout.',
                'description' => '<p class="text-[#475569] text-base leading-relaxed">Didesain untuk meluncurkan produk aplikasi digital terbaru. Dilengkapi dengan demonstrasi fitur interaktif, tabel perbandingan harga dinamis, uji coba gratis, dan integrasi formulir prospek otomatis.</p>

<h3>✨ Fitur Utama & Keunggulan Proyek</h3>
<ul class="list-disc pl-5 space-y-2 text-[#475569] my-4">
    <li><strong>Tabel Perbandingan Harga Interaktif:</strong> Membantu pengunjung memilih paket langganan yang sesuai.</li>
    <li><strong>Mikro-Animasi Smooth:</strong> Pengalaman interaksi premium tanpa memberatkan kecepatan website.</li>
</ul>',
                'image' => 'images/compro/porto3.webp',
                'gallery' => ['images/compro/porto3.webp', 'images/compro/porto1.webp', 'images/compro/porto2.webp'],
                'url' => 'https://klikweb.id',
                'technologies' => 'Laravel 12, Tailwind CSS, Vite',
                'is_featured' => true,
                'order' => 3,
            ],
        ];

        foreach ($portfolios as $porto) {
            Portfolio::updateOrCreate(['slug' => $porto['slug']], $porto);
        }

        // 3. Create Sample Site Settings
        $settings = [
            ['key' => 'hero_badge', 'value' => 'Jasa Pembuatan Website Profesional & Terpercaya', 'group' => 'hero'],
            ['key' => 'hero_title', 'value' => 'Solusi Website Modern untuk Mendorong Pertumbuhan Bisnis Anda', 'group' => 'hero'],
            ['key' => 'hero_description', 'value' => 'Kami membantu bisnis, perusahaan, dan UMKM memiliki website berkinerja tinggi, responsif, elegan, serta siap pakai.', 'group' => 'hero'],
            ['key' => 'about_title', 'value' => 'Membangun Kehadiran Digital yang Kuat & Berdampak', 'group' => 'about'],
            ['key' => 'whatsapp_number', 'value' => '6281285244048', 'group' => 'contact'],
            ['key' => 'contact_email', 'value' => 'klikweb26@gmail.com', 'group' => 'contact'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 4. Create Sample AI Knowledge Base
        $aiKnowledges = [
            [
                'topic' => 'Layanan & Paket Harga Website KlikWeb',
                'content' => 'KlikWeb menyediakan jasa pembuatan website profesional, cepat (90%+), responsif, dan ramah SEO. Pilihan paket meliputi:
1. Paket UMKM / Landing Page: Mulai Rp 1.500.000 (Desain modern 1 halaman, WhatsApp CTA, Domain & Hosting, SSL, SEO Dasar).
2. Paket Company Profile / Perusahaan: Mulai Rp 3.000.000 (Halaman lengkap Home, About, Services, Portofolio, Contact, CMS Admin untuk isi konten sendiri, SEO Tinggi).
3. Paket E-Commerce / Custom App: Mulai Rp 5.000.000+ (Katalog produk, Payment Gateway, Sistem Order, CMS Admin Lengkap).',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'topic' => 'Alamat Kantor & Kontak Resmi KlikWeb',
                'content' => 'Alamat Kantor KlikWeb Dev: Jl. Kebon Bawang III No. 40, Kebon Bawang, Tanjung Priok, Jakarta Utara.
Email: klikweb26@gmail.com
WhatsApp Resmi Admin: +62 812-8524-4048 (Tautan Chat: https://wa.me/6281285244048)
Instagram Resmi: @klikwebdev (https://www.instagram.com/klikwebdev)',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'topic' => 'Teknologi & Keunggulan KlikWeb',
                'content' => 'Keunggulan KlikWeb:
- Kecepatan & Performa Tinggi (90%+ di Google PageSpeed Insights).
- CMS Admin bawaan sehingga pengguna bisa mengubah isi konten, foto slider, portofolio, dan deskripsi secara mandiri.
- SEO Teroptimasi untuk Google Search Console (Siap naik ke halaman 1 Google).
- Garansi dan pemeliharaan gratis.',
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($aiKnowledges as $ak) {
            AiKnowledge::updateOrCreate(['topic' => $ak['topic']], $ak);
        }
    }
}
