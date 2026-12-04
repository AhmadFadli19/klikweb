# KlikWeb — Buat Website

Catatan pembaruan: alur awal kini menggunakan satu kolom percakapan, dikte, bantuan KlikWeb, dan publikasi gratis. Lihat [panduan terbaru](klikweb-conversation-publishing.md). Rincian di bawah mendokumentasikan versi formulir sebelumnya; editor detail, validasi, dan renderer tetap digunakan.

Status: implementasi lokal, 4 Desember 2026. Tidak ada publikasi produksi. Sumopod live sudah diuji dengan fixture kecil untuk generasi draft dan impor MD; lihat [hasil Sumopod](klikweb-sumopod.md). Mode template berfungsi tanpa AI.

## Cara mencoba

Buka `/buat-website`. Isi nama, jenis usaha, deskripsi, WhatsApp, dan 1–8 item. Tombol **Isi contoh** memakai usaha fiktif Dapur Sore; nomor WhatsApp sengaja kosong. Gunakan nomor bisnis sendiri untuk hasil yang akan dipakai.

1. Lengkapi informasi. Harga rupiah bulat bersifat opsional; PO memerlukan batas pemesanan, tanggal pemenuhan, serta cara ambil/kirim.
2. Pilih **Buat Draft dengan AI** jika sudah dikonfigurasi, atau **Buat draft template** yang jelas berlabel tanpa generasi AI.
3. Edit teks, harga, urutan item, kontak, tautan, desain, dan warna Terang/Gelap. Perubahan tidak memanggil AI kembali.
4. Periksa pesan pesanan/konsultasi melalui preview. Membuka WhatsApp tidak mengirim pesan otomatis.
5. Unduh HTML dan buka di browser. File belum online; konsultasi KlikWeb dapat membawa ringkasan brief yang sama melalui WhatsApp.

Desktop menampilkan editor dan preview berdampingan. Di HP, gunakan tab Edit informasi / Lihat preview. Mode HP membatasi iframe ke 360 px atau lebar layar bila lebih sempit. Label Desktop memakai lebar panel yang tersedia, bukan kanvas desktop yang diperkecil.

Draft tersimpan di localStorage browser yang sama selama 7 hari sejak perubahan terakhir, dengan versi skema dan waktu pembaruan. Gunakan **Hapus Draft** untuk menghapusnya. Tidak ada akun atau sinkronisasi. Bila penyimpanan ditolak/penuh, pekerjaan tetap bisa dilanjutkan selama halaman terbuka. Data rusak/kedaluwarsa tidak dirender dan tidak ditimpa sampai pengguna menghapusnya.

Nama dapat dilihat langsung saat diketik, termasuk sebelum membuat draft. Tersedia unggah Markdown/teks atau PRD dan tinjauan hasil sebelum menerapkan. Lihat [personalisasi dan impor dokumen](klikweb-import.md).

## Arsitektur

Stack tetap Laravel 12.69.1 (lockfile), Blade, Alpine.js, Tailwind CSS, dan Vite. Tidak ada database draft, queue baru, atau framework frontend baru.

- `GET /buat-website`: `WebsiteBuilderController@index`, halaman editor.
- `POST /api/website-drafts`: middleware web dengan CSRF, `LimitWebsiteDrafts`, `GenerateWebsiteRequest`, dan service generator terpisah dari chatbot.
- `WebsiteDraftGenerator` dan `WebsiteBriefImporter`: prompt/skema terpisah untuk copy dan ekstraksi dokumen; transport `StructuredDocumentClient` mendukung Sumopod Chat Completions dan Gemini langsung, satu request tanpa retry otomatis.
- `POST /api/website-briefs/import`: pembacaan dokumen lengkap dengan validasi hasil dan tinjauan di browser.
- `DraftSchemaValidator`: menolak field tidak dikenal, HTML, versi tidak sesuai, panjang teks berlebihan, serta ID item asing/duplikat.
- `resources/js/builder/data.js`: validasi browser, normalisasi nomor, pesan pesanan, dan restore state.
- `editor.js`: state Alpine, pemanggilan backend, penyimpanan lokal, dan download.
- `renderer.js`: markup tepercaya yang dipakai bersama oleh preview dan HTML hasil. Dua preset berbeda pada font, susunan hero, dan penyajian katalog.

AI hanya menghasilkan headline, ringkasan, teks tentang, serta deskripsi item menurut ID. Nama usaha/item, harga, kontak, tanggal, URL, dan kuantitas tetap berasal dari brief. Teks hasil AI tetap perlu diperiksa pemilik; validasi skema tidak membuktikan semua klaim faktual benar.

Prompt generasi copy hanya memuat nama, jenis, deskripsi, sasaran pelanggan, dan ID/nama/deskripsi item. Field kontak, harga, URL, serta tanggal tidak dikirim sebagai field tersendiri ke provider. Informasi yang ditulis sendiri di deskripsi tetap ikut dikirim. Data portofolio, admin, chatbot, dan sesi lain tidak masuk prompt.

## Keamanan dan batas versi awal

Backend membatasi payload generasi 32 KiB dan impor 128 KiB (document maksimal 20.000 karakter), menolak file biner, serta menerapkan 3 request/menit dan 20/jam **untuk IP dan sesi secara terpisah**. Generasi dan impor berbagi limiter; percobaan gagal/invalid juga memakai kuota. Respons 429 menyertakan `Retry-After`. Gunakan cache bersama bila ada beberapa instance. Limiter ini bukan batas biaya global dan perlu kontrol kuota tambahan untuk peluncuran publik besar.

Pengecualian CSRF lama dipersempit ke `/api/chat`; endpoint builder memerlukan token. Secret hanya di server. Endpoint hanya menerima alamat resmi yang telah ditentukan konfigurasi; browser tidak dapat memilih provider/model. Redirect provider dinonaktifkan agar header key tidak diteruskan ke host lain.

Preview memakai iframe `sandbox="allow-scripts"`, tanpa same-origin, popup, form, atau navigasi top. Pesan iframe diperiksa berdasarkan source window; shell menghitung ulang pesan berdasarkan ID dan jumlah yang dibatasi. Tautan HTTPS dan nomor WhatsApp divalidasi sebelum shell menawarkan pembukaan tab.

Teks selalu di-escape. JSON yang disisipkan ke HTML meng-encode `<`, `>`, `&`, serta pemisah Unicode; payload penutup script tidak menjadi markup. Skrip ekspor hanya milik aplikasi dan fungsinya self-contained agar tetap berjalan setelah minifikasi. HTML menyertakan CSS, CSP, serta JS lokal tanpa key, endpoint AI, font eksternal, atau CDN.

Tidak ada unggah gambar, hosting/domain otomatis, pembayaran, stok, akun pembeli, pengiriman pesan otomatis, atau backend hasil generasi. Wordmark memakai inisial/nama usaha. File dan navigasi/katalog dapat digunakan offline; WhatsApp serta tautan luar membutuhkan koneksi.

## Referensi provider yang diperiksa

Diperiksa 4 Desember 2026:

- [Sumopod-compatible API](https://docs.sumopod.com/guides/ai/openai-compatible-api): provider lokal aktif dengan Flash 3.8 untuk draft dan impor.
- [Model Gemini](https://aistudio.google.com/docs/models): referensi integrasi Gemini langsung yang tetap didukung.
- [Structured outputs](https://aistudio.google.com/docs/structured-output): JSON schema dengan validasi tambahan di aplikasi.
- [Interactions API](https://aistudio.google.com/api-reference/interactions-api/create-interaction): autentikasi header `x-goog-api-key`, request/response dan `model_output` steps.
- [Stateless interactions](https://aistudio.google.com/docs/interactions-overview): `store=false`.

Kedua model Sumopod telah diuji live secara lokal. Konfigurasi dan pengujian pada hosting produksi tetap perlu dilakukan terpisah.
