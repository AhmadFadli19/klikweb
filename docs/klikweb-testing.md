# Hasil pengujian KlikWeb

Tanggal: 4 Desember 2026. Lingkungan lokal: macOS, PHP 8.5.13, Laravel 12.69.1 (lockfile), Node 26.13.1, Vite 8.4.1, SQLite dan Chrome headless. Pengujian ini bukan pengujian produksi atau uji pengguna.

## Kondisi awal dan perbaikan yang terverifikasi

Checkout awal bersih, branch `main`, tanpa vendor, node_modules, `.env`, atau database lokal. Tidak ditemukan AGENTS.md pada repository atau jalur induk yang diperiksa. `ai_rules.md` mengacu desain PDF lama; cakupan redesign baru dari pengguna diprioritaskan, dengan logo/brand tetap dipakai.

- Tes awal gagal karena APP_KEY belum disiapkan. Tes kini memakai key khusus pengujian dan SQLite in-memory dengan RefreshDatabase. Konfigurasi lokal memakai key yang dibuat sendiri, bukan nilai contoh lama.
- Build awal gagal karena plugin font mengunduh Instrument Sans dari Bunny. Font tersebut tidak dipakai pada stylesheet utama. Konfigurasi itu dihapus; build sekarang tidak membutuhkan jaringan/font eksternal.
- Composer awal memperingatkan lock tidak sinkron. Metadata lock diselaraskan tanpa mengganti versi dependency Composer; `composer validate --no-check-publish` lulus.
- Audit npm awal melaporkan 5 advisori (3 high, 2 critical) pada dependency pengembangan/transitif. `npm audit fix --ignore-scripts` memperbarui versi dalam rentang yang telah diizinkan, termasuk Vite 8.4.1. Audit setelahnya melaporkan 0 kerentanan pada saat pemeriksaan.
- Pengujian browser menemukan runtime ekspor yang bergantung pada nama helper sebelum minifikasi. Helper dibuat self-contained dan diberi parameter eksplisit; alur produk, pesan WhatsApp, dan file offline pada bundle produksi kemudian lulus.
- Pemulihan JSON rusak sebelumnya menampilkan pesan parser Inggris. Kini menampilkan instruksi pemulihan Indonesia dan tombol hapus tetap bekerja.
- Route chatbot duplikat dengan trailing slash menimpa nama route akibat normalisasi Laravel. Disisakan satu definisi yang tetap menerima URL tersebut; nama route kembali tersedia.

## Pemeriksaan otomatis yang dijalankan

| Perintah | Hasil |
| --- | --- |
| `php artisan test --compact` menggunakan PHP 8.5 | 40 tes lulus, 158 assertions |
| `npm test` | 17 tes Node lulus |
| `npm run build` | Lulus, bundle CSS/JS produksi di public/build |
| `php artisan view:cache` | Lulus, semua Blade dapat dikompilasi |
| `composer validate --no-check-publish` | Lulus |
| `git diff --check` | Lulus |
| `php artisan klikweb:refresh-content --apply` dua kali | Tiga karya tetap tiga, eksekusi kedua tidak mengubah data |
| Browser suite terhadap server lokal | 21 kelompok pemeriksaan lulus (15 regresi + 6 personalisasi/impor); tidak ada exception JavaScript |

Tes backend meliputi input F&B/jasa, variasi nomor Indonesia, informasi PO yang kurang, harga pecahan, URL berbahaya, ID duplikat, field/output AI tidak sah, HTML model, timeout/429/5xx provider, key kosong, payload terlalu besar, kedua jendela limiter, limiter sesi ketika IP berubah, CSRF ditolak/diterima, seeder idempotent dengan data lama, preview/rollback command, kebijakan harga chatbot, serta halaman admin yang diakses sebagai admin dan tanpa login.

Tes Node meliputi normalisasi nomor, harga integer, tanggal kalender, ID mapping, subtotal dengan harga sebagian belum diketahui, konsultasi jasa, escaping penutup script/HTML, HTML mandiri, revisi harga, draft kedaluwarsa/rusak/tidak kompatibel, nama file, dan protokol URL.

## Pengujian browser dan visual

Script: `tests/browser/builder.mjs`. Dijalankan terhadap `http://127.0.0.1:8000`, menggunakan hasil `npm run build`, tanpa server Vite development.

- Beranda, katalog portofolio, detail Beskabean, dan builder sebelum draft diperiksa pada 360, 768, 1440 px. Tidak ada overflow horizontal; gambar beranda selesai dimuat. Menu HP dapat dibuka dan menutup setelah pemilihan tautan.
- Builder setelah draft diperiksa pada ketiga lebar. Tab HP dan batas lebar iframe diuji. Screenshot diperiksa untuk keterbacaan, layout, thumbnail, tombol, dan kontak.
- Alur nyata template: isi contoh + nomor fixture, buat draft, pilih jumlah, periksa subtotal dan URL WhatsApp tanpa membuka/mengirim pesan, ubah harga, download, restore setelah reload.
- HTML hasil dibuka melalui `file://` dalam context offline. CSS, katalog, kuantitas, perhitungan, dan penyusunan pesan bekerja. Tidak ada overflow pada 360 px.
- Preset Rapi/jasa tidak menampilkan input keranjang produk. Layanan pilihan masuk pesan konsultasi.
- PO tanpa tanggal mencegah pembuatan draft; field ditandai invalid.
- Draft dapat dihapus. localStorage rusak tidak dirender; pengguna dapat mulai ulang. localStorage yang ditolak tidak menghentikan editor atau unduhan.
- AI browser diuji dengan fixture respons, lalu respons timeout mock. Draft sebelumnya dan input tetap ada. Ini bukan panggilan provider live.
- Payload `</script><script>…` tetap menjadi teks di preview dan HTML hasil; variabel penanda script tidak terbentuk.
- Fokus dialog, Escape, serta menu HP diuji. Pengujian screen reader dan perangkat fisik belum dilakukan.

Hasil terstruktur: [verification-results.json](verification-results.json).

Screenshot untuk review:

- [Beranda desktop](previews/beranda-desktop.jpg)
- [Builder desktop](previews/builder-desktop.jpg)
- [Builder HP](previews/builder-mobile.jpg)
- [HTML hasil di HP](previews/hasil-mobile.jpg)

Token warna teks utama/sekunder, biru CTA, dan kedua preset diperiksa melalui perhitungan rasio WCAG: biru di putih 5,17:1, biru di biru muda 4,75:1, teks sekunder di latar builder 7,06:1, tombol Hangat 8,61:1, dan tombol Rapi 9,32:1. Teks normal yang dipakai harus mencapai 4,5:1; focus, pengurangan animasi, label input/error, dan navigasi keyboard tersedia. Ini bukan sertifikasi audit aksesibilitas menyeluruh.

## Mengulang browser suite

Playwright hanya digunakan sebagai alat pengujian, tidak menjadi dependency aplikasi. Contoh instalasi sementara:

```sh
npm install --prefix /tmp/klikweb-browser playwright --ignore-scripts
```

Jalankan server lokal yang sudah dimigrasikan dan diisi melalui command konten, lalu pada macOS:

```sh
PLAYWRIGHT_MODULE=/tmp/klikweb-browser/node_modules/playwright/index.mjs \
BROWSER_BIN='/Applications/Google Chrome.app/Contents/MacOS/Google Chrome' \
ARTIFACT_DIR=/tmp/klikweb-verification \
node tests/browser/builder.mjs
```

Linux dapat memakai executable Chromium yang tersedia melalui BROWSER_BIN, atau memasang browser Playwright di lingkungan tes. BUILDER_BASE_URL dapat diubah bila port lokal berbeda. Suite memakai usaha/nomor fixture, mengganti localStorage pada context tes, dan melakukan interception respons AI; jangan menjalankannya pada situs produksi atau menggambarkannya sebagai AI live.

## Verifikasi personalisasi dan impor

Suite tambahan `tests/browser/personalization.mjs` lulus 6 kelompok pemeriksaan, menggunakan bundle produksi yang sama. Regresi 15 kelompok sebelumnya juga dijalankan ulang dan lulus setelah penambahan fitur.

- Mengetik nama sebelum membuat draft memperbarui brand, judul, dan footer. Placeholder tidak mengaktifkan unduhan.
- Keempat kombinasi Hangat/Rapi × Terang/Gelap diuji melalui warna latar aktual pada browser dan perhitungan kontras teks utama, teks sekunder, serta tombol (semuanya ≥ 4,5:1).
- Judul template mengikuti nama; judul manual dipertahankan. Warna dan pengaturan judul dipulihkan setelah reload. HTML gelap dibuka melalui file:// secara offline dan mempertahankan nama/warna.
- File Markdown nyata dibaca lengkap, hasil tinjauan tidak mengubah nama/formulir sebelum diterapkan. Sesudah diterapkan, tema/desain/item dari dokumen muncul pada draft.
- Request AI impor diuji dengan fixture yang memeriksa teks dokumen lengkap termasuk penanda di bagian akhir. Error mock mempertahankan dokumen dan formulir.
- Dokumen melebihi batas ditolak tanpa pemotongan. Tampilan impor/tema gelap diperiksa pada 360 px, tanpa overflow atau exception JavaScript.

Tes backend tambahan memverifikasi penerusan isi dokumen penuh, validasi output ekstraksi, penolakan harga yang tidak ada di sumber, key kosong, CSRF, limiter bersama, dan enum warna. Tes Node tambahan memverifikasi UTF-8, ukuran, penolakan biner/PDF, parser label/tabel, informasi hilang, excess item, tema, serta migrasi draft lama.

Bukti tambahan: [personalization-results.json](personalization-results.json), [tema gelap desktop](previews/builder-dark-desktop.jpg), [tema gelap HP](previews/builder-dark-mobile.jpg).

Untuk mengulang suite tambahan, gunakan environment Playwright/BROWSER_BIN yang sama dan ganti script menjadi `node tests/browser/personalization.mjs`. AI Sumopod juga diuji live secara terpisah pada fixture kecil.

## Integrasi Sumopod live

38 tes backend mencakup 6 tes khusus adapter Sumopod: pemilihan Flash/Flash Lite, header Bearer, JSON schema, pelindungan key, output terpotong, serta endpoint asing. Tes Node tetap 17 dan tidak membuat panggilan berbayar.

Dua fixture service live lulus pada 4 Desember 2026: draft Flash 200/lolos skema dan impor Flash Lite 200/lolos fakta nama/harga/tema. Tombol AI pada browser lokal diperiksa aktif. Pemindaian source/aset Git menemukan 0 salinan key. Percobaan awal gagal pada resolusi DNS; timeout koneksi diperbaiki dan pengujian diulang secara eksplisit. [Rincian dan batas bukti](klikweb-sumopod.md), [metadata live](sumopod-live-results.json).

## Yang belum terverifikasi

- AI live sudah diuji untuk satu draft dan satu MD kecil melalui Sumopod. Kualitas di seluruh jenis usaha, PRD besar, beban serentak, dan lingkungan produksi belum diuji.
- Chatbot AI live lama belum diuji atau dimigrasikan. Jawaban lokal harga dan tampilan asistennya diuji.
- Tidak ada deployment, domain/hosting pengguna, pengiriman pesan WhatsApp, pengujian pembayaran, atau perubahan layanan live.
- Backend situs portofolio bukan sasaran pengujian; screenshot dan halaman publik hanya membuktikan keadaan visual saat diambil.
- Uji pengguna belum dilakukan. Lembar untuk pencatatan tersedia pada dokumen pitch, tanpa angka hasil yang diisi sebelumnya.

## Pemeriksaan Google AI dan persiapan push

Key Google dapat membaca daftar model (200), tetapi Argon ditolak untuk pengguna baru (404) dan Carbon memiliki kuota Free Tier 0 (429). Tidak ada generasi Google yang berhasil dan tidak ada perpindahan provider otomatis. Sumopod tetap provider aktif. Dua tes mock tambahan memverifikasi prefix authorization key AQ., konfigurasi Carbon/thinking, dan tidak ada fallback saat kuota habis. [Rincian Google](klikweb-google.md).

Impor MD dengan Flash 3.8 juga diuji live setelah pengguna meminta prioritas kualitas untuk kedua tugas: HTTP 200, nama/harga/tema sesuai fixture. Konfigurasi aktif kini Flash 3.8 untuk draft dan impor. [Bukti Flash import](sumopod-flash-import-results.json).
