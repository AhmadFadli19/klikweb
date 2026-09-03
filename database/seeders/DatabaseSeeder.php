<?php

namespace Database\Seeders;

use App\Models\AiKnowledge;
use App\Models\Portfolio;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Default Admin User
        User::updateOrCreate(
            ['email' => 'admin@klikweb.id'],
            [
                'name' => 'Administrator KlikWeb',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        // 2. Create Initial Portfolios
        $portfolios = [
            [
                'title' => 'Website Corporate E-Commerce Store',
                'slug' => 'website-corporate-ecommerce-store',
                'category' => 'E-Commerce & Retail',
                'client_name' => 'PT Toko Maju Jaya',
                'short_description' => 'Platform toko online modern dengan integrasi payment gateway dan performa kecepatan tinggi.',
                'description' => '<p class="text-[#475569] text-base leading-relaxed">Website e-commerce ini dibangun menggunakan arsitektur modern yang memprioritaskan kecepatan akses, kenyamanan navigasi pelanggan, serta kemudahan pengelolaan produk bagi admin.</p>

<h3>✨ Fitur Utama & Keunggulan Proyek</h3>
<ul class="list-disc pl-5 space-y-2 text-[#475569] my-4">
    <li><strong>Desain Ultra Responsif:</strong> Tampilan sempurna di seluruh ukuran layar smartphone, tablet, dan desktop.</li>
    <li><strong>Fast Loading (Skor 90%+):</strong> Optimasi gambar WebP dan skrip terstruktur untuk loading instan.</li>
    <li><strong>Manajemen Produk Mudah:</strong> Panel CMS admin khusus untuk menambah, mengubah, dan memantau stok produk secara realtime.</li>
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
                'client_name' => 'KONSULTAN UTAMA DIGITAL',
                'short_description' => 'Website profil perusahaan profesional untuk kantor konsultan bisnis dan keuangan.',
                'description' => '<p class="text-[#475569] text-base leading-relaxed">Website company profile yang dirancang untuk menyampaikan kredibilitas dan keahlian tim konsultan bisnis kepada calon klien institusi.</p>

<h3>✨ Fitur Utama & Keunggulan Proyek</h3>
<ul class="list-disc pl-5 space-y-2 text-[#475569] my-4">
    <li><strong>Integrasi Layanan & Paket:</strong> Penjelasan rinci setiap paket konsultasi beserta estimasi biaya.</li>
    <li><strong>Formulir Jadwal Konsultasi Direct WA:</strong> Calon klien dapat langsung membuat janji konsultasi via WhatsApp Admin.</li>
</ul>',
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
                'description' => '<p class="text-[#475569] text-base leading-relaxed">Didesain untuk meluncurkan produk aplikasi digital terbaru. Dilengkapi dengan demonstrasi fitur interaktif, tabel perbandingan harga dinamis, uji coba gratis, dan integrasi formulir prospek otomatis.</p>',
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
            ['key' => 'whatsapp_number', 'value' => '6281285244048', 'group' => 'contact'],
            ['key' => 'company_email', 'value' => 'klikweb26@gmail.com', 'group' => 'contact'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }

        // 4. Create Initial AI Knowledge Base Records
        $knowledges = [
            [
                'topic' => 'Profil & Keunggulan KlikWeb',
                'content' => 'KlikWeb (KlikWeb Dev) adalah digital agency jasa pembuatan website profesional di Indonesia. Kami menghadirkan website dengan kecepatan loading tinggi (skor 90%+), desain modern, responsif, bergaransi, dan siap pakai untuk meningkatkan kredibilitas bisnis Anda.',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'topic' => 'Pilihan Paket & Estimasi Harga Website',
                'content' => "1. Paket UMKM / Landing Page: Mulai Rp 1.500.000 (Desain 1 Halaman, Fast Loading, SSL, Domain & Hosting, WA CTA).\n2. Paket Company Profile: Mulai Rp 3.000.000 (Multi-halaman, CMS Admin Kelola Sendiri, SEO Tinggi, Portofolio).\n3. Paket E-Commerce / Custom App: Mulai Rp 5.000.000+ (Toko Online, Payment Gateway, Katalog Produk, Admin CMS).",
                'order' => 2,
                'is_active' => true,
            ],
            [
                'topic' => 'Alamat Kantor & Kontak Admin KlikWeb',
                'content' => "Alamat Kantor Resmi: Jl. Kebon Bawang III No. 40, Kebon Bawang, Tanjung Priok, Jakarta Utara.\nEmail: klikweb26@gmail.com\nWhatsApp Admin: +62 812-8524-4048 (https://wa.me/6281285244048)\nInstagram: @klikwebdev (https://www.instagram.com/klikwebdev?igsi=a2R4Zjg2djU5c3B0)",
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($knowledges as $k) {
            AiKnowledge::updateOrCreate(['topic' => $k['topic']], $k);
        }

        // 5. Create Sample Team Developer Members
        $teamMembers = [
            [
                'name' => 'Ahmad Fadli',
                'slug' => 'ahmad-fadli',
                'role' => 'Lead Fullstack & AI Developer',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop',
                'bio' => 'Lead Fullstack Architect dengan pengalaman 6+ tahun dalam membangun aplikasi web skala enterprise, arsitektur Laravel kencang, dan integrasi AI pintar.',
                'specializations' => 'Laravel 12, Vue/React, Tailwind CSS, Google Gemini AI API, Cloud Optimization',
                'certificates' => [
                    ['title' => 'AWS Certified Solutions Architect', 'year' => '2024', 'issuer' => 'Amazon Web Services'],
                    ['title' => 'Google Certified Professional Cloud Developer', 'year' => '2023', 'issuer' => 'Google Cloud'],
                    ['title' => 'Laravel Certified Fullstack Developer', 'year' => '2022', 'issuer' => 'Laravel LLC'],
                ],
                'projects_handled' => [
                    ['title' => 'Website Corporate E-Commerce Store', 'role' => 'Lead Fullstack', 'desc' => 'Arsitektur backend Laravel, payment gateway, & UI ultra fast.'],
                    ['title' => 'Portal Layanan Jasa Financial Advisory', 'role' => 'Backend Architect', 'desc' => 'CMS Admin & keamanan enkripsi data tinggi.'],
                    ['title' => 'KlikWeb AI Chatbot Assistant Engine', 'role' => 'AI Engineer', 'desc' => 'Integrasi Gemini API & local keyword matching.'],
                ],
                'cv_url' => 'https://klikweb.blog/downloads/cv-ahmad-fadli.pdf',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => 'https://github.com/AhmadFadli19',
                'whatsapp_number' => '6281285244048',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Rizky Pratama',
                'slug' => 'rizky-pratama',
                'role' => 'Senior UI/UX & Frontend Specialist',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop',
                'bio' => 'Desainer UI/UX & pakar performa frontend yang berfokus menciptakan antarmuka pengguna yang sangat responsif, indah, dan berkonversi tinggi.',
                'specializations' => 'Figma UI/UX Design, Tailwind CSS, Alpine.js, Web Performance Optimization',
                'certificates' => [
                    ['title' => 'Google UX Design Professional Certificate', 'year' => '2023', 'issuer' => 'Google Certifications'],
                    ['title' => 'Certified Web Performance Specialist', 'year' => '2024', 'issuer' => 'Web.dev Academy'],
                ],
                'projects_handled' => [
                    ['title' => 'Platform Landing Page Modern SaaS', 'role' => 'Lead UI/UX Designer', 'desc' => 'Mikro-animasi interaktif & layout responsif mobile.'],
                    ['title' => 'KlikWeb Modern Design System', 'role' => 'Frontend Specialist', 'desc' => 'Desain komponen UI glassmorphism modern.'],
                ],
                'cv_url' => 'https://klikweb.blog/downloads/cv-rizky-pratama.pdf',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => 'https://github.com',
                'whatsapp_number' => '6281285244048',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Bagas Setiawan',
                'slug' => 'bagas-setiawan',
                'role' => 'Backend & Cloud Infrastructure Engineer',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=400&auto=format&fit=crop',
                'bio' => 'Spesialis infrastruktur cloud, server optimization, dan database tuning untuk memastikan website berjalan kencang tanpa downtime.',
                'specializations' => 'PHP 8.3/8.5, Nginx, MySQL/PostgreSQL Tuning, Server Security, Docker',
                'certificates' => [
                    ['title' => 'Certified Linux System Administrator', 'year' => '2023', 'issuer' => 'Red Hat / Linux Foundation'],
                    ['title' => 'Database Performance Tuning Certification', 'year' => '2024', 'issuer' => 'Oracle Academy'],
                ],
                'projects_handled' => [
                    ['title' => 'Cloud Server & DB Optimization KlikWeb', 'role' => 'DevOps Engineer', 'desc' => 'Optimasasi Nginx & Caching Hostinger 90%+.'],
                    ['title' => 'E-Commerce Database Architecture', 'role' => 'Database Architect', 'desc' => 'Tuning query transaksi toko online skala besar.'],
                ],
                'cv_url' => 'https://klikweb.blog/downloads/cv-bagas-setiawan.pdf',
                'linkedin_url' => 'https://linkedin.com',
                'github_url' => 'https://github.com',
                'whatsapp_number' => '6281285244048',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($teamMembers as $tm) {
            TeamMember::updateOrCreate(['slug' => $tm['slug']], $tm);
        }
    }
}
