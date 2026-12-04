# Menjalankan dan menyiapkan rilis KlikWeb

## Lingkungan dan instalasi lokal

Implementasi diperiksa dengan PHP 8.5.13, Laravel 12.69.1 dari lockfile, Node 26.13.1, npm 11.20.0, SQLite, dan Chrome lokal. PHP default host 8.6 menghasilkan deprecation dari dependency, sehingga pengujian menggunakan `/opt/homebrew/opt/php@8.5/bin/php`. Tidak ada versi framework yang diganti. Metadata Composer lock diselaraskan tanpa mengganti versi paket.

```sh
composer install
npm ci --ignore-scripts
cp .env.example .env
php artisan key:generate
```

Sesuaikan `.env` lokal:

```dotenv
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/klikweb/database/database.sqlite
SESSION_DRIVER=file
CACHE_STORE=file
SUMOPOD_API_KEY=
```

Buat file SQLite bila belum ada, kemudian:

```sh
php artisan migrate
php artisan klikweb:refresh-content
php artisan klikweb:refresh-content --apply
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

Jangan jalankan `DatabaseSeeder` lama untuk menyiapkan fitur ini: ia berisi akun/contoh konten lama yang berada di luar pekerjaan ini. Database lokal baru pada implementasi ini hanya dimigrasikan dan diisi tiga portofolio serta dua pengaturan hero. Akun admin tidak dibuat otomatis; gunakan akun milik pengelola yang memang sudah tersedia.

## Pembaruan konten yang dapat direview

Beranda kini selalu menyertakan Beskabean, AMP, dan Foundly dari katalog kode, termasuk jika database hosting belum diisi tiga karya tersebut. Record yang sudah ada tetap digunakan; halaman publik tidak menulis database. Karya lain tetap tersimpan dan tersedia di katalog portofolio. Pilihan karya pada hero, popup screenshot, dan tautan website asli tidak memerlukan konfigurasi AI. Untuk menambahkan record halaman detail/katalog dan memperbarui hero yang disimpan database, gunakan command di bawah.

`php artisan klikweb:refresh-content` hanya mempratinjau rencana. `--apply` secara eksplisit memperbarui:

- Tiga karya Beskabean, Alfian Mahendra & Partners, dan Foundly UPNVJ, featured pada urutan -30/-20/-10.
- `hero_title` dan `hero_description` sesuai brief yang disetujui.

Data lama tidak dihapus. Pencocokan memperhitungkan URL dengan/tanpa trailing slash, slug, serta judul. Slug dan gambar yang sudah diisi pada record yang cocok dipertahankan. Jika ada beberapa kandidat, pembaruan dibatalkan untuk pemeriksaan admin. `client_name` dan technologies tidak ditebak/diisi. Label proyek berasal dari URL dikenal, ditampilkan pada beranda, katalog, dan detail.

Command menyimpan snapshot sebelum perubahan pada `storage/app/klikweb-backups/content-<id>.json` (diabaikan Git dan berada di luar public). Catat nama yang dicetak command. Menjalankan `--apply` kedua kali tidak menggandakan karya.

Rollback konten:

```sh
php artisan klikweb:refresh-content --restore=content-NAMA-YANG-DICETAK.json
```

Rollback membandingkan state saat ini dengan snapshot setelah perubahan. Jika admin sudah mengeditnya lagi, proses dibatalkan supaya edit baru tidak tertimpa. Snapshot menyimpan konten; perlakukan sebagai backup internal, jangan unggah ke public. Simpan bersama backup database sebelum deployment.

Alternatif untuk menambah **hanya** portofolio adalah `php artisan db:seed --class=ShowcaseSeeder`; ini idempotent, tetapi tidak membuat snapshot rollback. Utamakan command di atas bila membutuhkan pemulihan otomatis. Tidak ada migrasi skema baru atau reset database pada perubahan ini.

## Konfigurasi AI

```dotenv
SUMOPOD_API_KEY=
WEBSITE_BUILDER_PROVIDER=sumopod
WEBSITE_BUILDER_MODEL=gemini/gemini-3.8-flash
WEBSITE_BUILDER_IMPORT_MODEL=gemini/gemini-3.8-flash
WEBSITE_BUILDER_ENDPOINT=https://ai.sumopod.com/v1/chat/completions
WEBSITE_BUILDER_CONNECT_TIMEOUT=10
WEBSITE_BUILDER_TIMEOUT=25
WEBSITE_BUILDER_MAX_TOKENS=2048
```

Simpan key melalui environment server, tanpa awalan VITE_. `.env.example` sudah dikosongkan dari nilai yang tampak seperti credential sebelumnya. Pemilik perlu meninjau dan mengganti credential yang pernah terekspos di repository; penggantian APP_KEY produksi perlu memperhitungkan data terenkripsi/sesi. Riwayat Git tidak diubah dalam pekerjaan ini.

Tanpa key, formulir, template, editor, penyimpanan lokal, dan ekspor tetap dapat digunakan; tombol AI tidak aktif. Awalan `AQ.` merupakan format authorization key Google yang valid; awalan key saja tidak menentukan akses atau kuotanya. Mengisi key bukan bukti provider sudah berhasil digunakan.

Setelah konfigurasi:

```sh
php artisan config:clear
```

Uji satu brief fiktif kecil, periksa respons sukses, kuota provider, teks hasil, dan error state. Chatbot lama tetap integrasi terpisah; model hardcoded lamanya belum dimigrasikan atau diuji live. Jawaban harga selalu memakai kebijakan konsultasi lokal dan tidak bergantung pada AI.

## Persiapan produksi

1. Backup database, storage, environment, dan release aktif. Review diff dan hasil tes.
2. Install dari lockfile dan build aset. Public build mengikuti pola repository yang sudah dilacak Git. Build kini tidak membutuhkan unduhan font.
3. Gunakan konfigurasi DB produksi yang sudah ada; set `APP_ENV=production`, `APP_DEBUG=false`, APP_URL domain sebenarnya dan session/cookie HTTPS sesuai hosting. Jangan mengganti APP_KEY yang sedang dipakai tanpa rencana migrasi.
4. Jalankan migrasi yang memang belum diterapkan, pratinjau command konten, lalu terapkan hanya setelah peninjauan pemilik. Perubahan ini tidak memerlukan migrasi baru.
5. Jalankan `php artisan config:cache`, `php artisan view:cache`; pastikan storage/cache dapat ditulis.
6. Verifikasi beranda, builder, portofolio, login/admin, kontak, chatbot harga, CSRF, unduhan, serta AI live bila diaktifkan.
7. Periksa IP asli melalui konfigurasi trusted proxy milik host; terapkan cache limiter bersama untuk multi-instance serta kuota biaya provider.

Rollback kode: kembalikan release/build sebelumnya dan bersihkan/bangun ulang cache konfigurasi/view. Rollback konten memakai snapshot di atas bila state belum berubah lagi. Tidak perlu `migrate:fresh`, penghapusan tabel, atau menjalankan seeder utama.

Deployment, merge, dan perubahan layanan live belum dilakukan.

## Aset portofolio

Screenshot asli diambil dari tiga URL publik pada 4 Desember 2026, diverifikasi bukan halaman error/loading, lalu dioptimasi menjadi JPEG 1200 × 833. Screenshot Foundly memakai bagian fitur, katalog kosong, dan alur untuk menghindari detail identitas pada ilustrasi hero. Aset tersedia pada `public/images/portfolio/`.

Beskabean berlabel demo, AMP contoh implementasi, Foundly proyek akademik. Akses situs bukan pengujian backend atau verifikasi klaim bisnis. Fallback gambar netral menyatakan pratinjau belum tersedia. Tidak ada screenshot buatan AI.

## Penambahan personalisasi dan impor

Tidak ada dependency atau migrasi database tambahan. Jalankan build untuk memasukkan pilihan warna dan pembaca MD. Endpoint impor memakai key/provider yang sama dan model yang dapat dipilih terpisah (kini Flash 3.8 sesuai prioritas kualitas), dengan batas output ekstraksi 4096 token. Tanpa key, impor berlabel lokal tetap berjalan. Draft browser lama dimigrasikan ke warna Terang secara otomatis. Detail format dan privasi: [klikweb-import.md](klikweb-import.md).

Sumopod lokal telah diuji live untuk dua fixture kecil. Model, penyimpanan key privat, batas request, dan bukti hasil dijelaskan di [klikweb-sumopod.md](klikweb-sumopod.md). Chatbot lama tidak dimigrasikan dalam pengaturan ini.
