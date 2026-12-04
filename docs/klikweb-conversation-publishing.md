# Builder percakapan dan publikasi gratis

## Desainer visual (chat-v5)

Kartu draft menyediakan **Desain & gambar**: tiga template, enam palet, warna utama kustom, mode terang/gelap, jarak, sudut, teks tombol, serta unggah logo dan foto utama. AI berperan sebagai web designer dengan parameter yang didukung dan tanpa membuat fakta bisnis. Pengaturan tampil langsung; gambar ikut ke hosting dan HTML, tanpa diteruskan ke model. Rincian parameter, format MD, dan batas gambar ada di [klikweb-designer.md](klikweb-designer.md).

Verifikasi rilis: 54 tes PHP (254 assertion), 31 tes JavaScript, serta Chrome desktop/HP. Browser memeriksa optimasi unggahan, gambar termuat di preview dan halaman pengunjung, perubahan palet/template, HTML mandiri, revisi tanpa kehilangan gambar, pemulihan draft, publikasi/pembaruan, serta chat baru dengan URL terpisah dan pembatalan situs uji. Revisi kompleks menggunakan respons model simulasi; pengujian ini tidak mengklaim pengujian live provider AI baru.

## Studio chat terbaru (chat-v4)

Perbaikan reset: Mulai ulang melepas publikasi aktif dari chat baru dan mengosongkan URL/status, tanpa menghapus website lama. Kemampuan kelola publikasi disimpan dalam daftar lokal Website saya. Pembuatan dari MD baru (termasuk tempel Markdown) membuat publikasi baru; revisi percakapan tetap memperbarui situs aktif yang sama. Website lama dapat dibuka dan dinonaktifkan dari Website saya. Dokumen/pesan panjang tampil ringkas dengan pilihan membuka isi, dan kartu draft diperkecil agar chat tetap terbaca.

Regresi ini sudah diperiksa dengan 26 tes JavaScript serta browser: terbitkan situs A, mulai ulang, reload, tempel MD Laras, terbitkan situs B, pastikan URL berbeda dan A tidak berubah, lalu batalkan keduanya melalui kontrol masing-masing. Tidak ada penghapusan website otomatis saat reset.

Halaman `/buat-website` kini berupa satu percakapan dengan composer di bawah. Hasil website muncul sebagai kartu draft; Lihat draft membuka preview terpisah. Tampilan dua kolom yang selalu terbuka tidak lagi digunakan. Draft lama dipertahankan dan ditampilkan sebagai kartu, tanpa menghapus pilihan warna pengguna. Respons halaman memakai header no-store untuk mengurangi tampilan usang setelah deployment.

Pesan lanjutan tanpa lampiran merevisi website saat ini, bukan membuat usaha baru. Revisi judul/nama/deskripsi/harga/kontak dan tema yang eksplisit diproses langsung; permintaan lebih bebas memakai POST `/api/website-revisions` dengan draft saat ini dan maksimal enam pesan konteks. AI mengembalikan operasi perubahan terstruktur, bukan HTML. Field, ID produk, panjang teks, nama baru, nomor, dan nominal harga diperiksa. Jika permintaan gagal, draft sebelumnya tetap ada. Publikasi tetap memerlukan klik pengguna dan memperbarui URL yang sama.

Riwayat maksimal 40 pesan disimpan bersama draft di browser selama tujuh hari. Teks sangat panjang disimpan sebagian dengan penanda yang jelas; dokumen asli tetap dibaca lengkap saat dikirim dan tidak disimpan sebagai lampiran di riwayat. Riwayat lama yang belum tersedia mendapat pesan pengantar baru tanpa menghapus draft. Belum ada akun atau sinkronisasi antarperangkat.

Pemeriksaan studio: 52 tes PHP dan 25 tes JavaScript lolos. `npm run test:chat` mencakup chat → MD → kartu draft → revisi nama/judul/harga → konteks AI simulasi → kegagalan mempertahankan draft → pemulihan riwayat → preview/bantuan → hosting/update/revoke → dialog pesanan → layar desktop/HP. Pemeriksaan browser memakai server lokal dengan cache array agar kuota percobaan sebelumnya tidak mengganggu; pengujian PHP tetap memeriksa layanan secara terpisah.

Perintah pengujian browser menerima `PLAYWRIGHT_MODULE`, `BROWSER_BIN`, dan `BUILDER_BASE_URL`, seperti tes browser lama. Jalur legacy `tests/browser/builder.mjs` mendokumentasikan UI formulir sebelumnya; gunakan tes chat untuk UI studio terbaru.

Alur terbaru: kirim cerita/MD/dikte → website langsung muncul → Hosting gratis. Tidak ada langkah konfirmasi ekstraksi atau tanya-jawab wajib. Pengguna memeriksa hasil sebelum menerbitkan; formulir lengkap tersedia lewat Edit detail. Nama yang belum ada memakai placeholder yang diberitahukan, tanpa produk, harga, nomor, atau alamat rekaan.

Dokumen berlabel seperti Laras Studio dan Rona Bakery dibaca langsung di browser tanpa request AI. Pembaca mengenali profil usaha, tabel katalog, katalog per heading produk, harga/satuan, isi paket, judul pembuka, jam operasional, dan ketentuan PO relatif H-1/H-3 sebagai teks. Dokumen lengkap tetap diperiksa batasnya. Cerita bebas memakai satu request AI untuk ekstraksi dengan anggaran keluaran maksimal 8192 token; tidak diikuti request AI kedua untuk copy. Jika AI gagal tetapi informasi lokal cukup, fallback template dijelaskan. Hasil terpotong tidak dipakai sebagai sukses.

Dikte menggunakan SpeechRecognition/webkitSpeechRecognition jika browser mendukung. Bahasa Indonesia, hasil sementara tampil sebagai teks, berhenti saat dikirim/dihapus atau halaman dilepas. Tidak ada kirim otomatis. Mikrofon dan koneksi/dukungan browser memengaruhi ketersediaan; input teks dan MD tetap bisa dipakai. Browser dapat memakai layanan pengenalan suara eksternal. Rekaman tidak diunggah ke server KlikWeb. Izin nyata dan akurasi suara perlu diperiksa di perangkat pengguna; tes otomatis memakai simulasi callback.

## Publikasi

- POST `/api/published-sites`: menerima brief dan teks draft terstruktur, bukan HTML atau kode arbitrer. Copy divalidasi ulang. WhatsApp dan produk dapat dikosongkan; kontak, katalog, dan kontrol pesanan yang tidak relevan disembunyikan. Nomor yang diisi tetap harus valid.
- GET `/s/{id}`: halaman publik dengan renderer yang sama seperti preview/ekspor, di dalam iframe sandbox. Tampilan tetap memerlukan JavaScript. Halaman versi awal diberi noindex; domain sendiri dan SEO lanjutan belum termasuk.
- DELETE `/api/published-sites/{id}`: membatalkan publikasi dengan token kelola yang benar.
- Update memakai ID dan token yang sama, sehingga URL tidak berubah. Perubahan draft tidak diterbitkan otomatis.
- JSON disimpan atomik di `storage/app/klikweb-sites`, di luar public. Token acak disimpan hanya dalam bentuk hash di server; kemampuan kelola dikembalikan ke browser dan disimpan terpisah di localStorage. Token tidak muncul di URL publik atau halaman publik.
- Kehilangan data browser berarti kehilangan akses kelola mandiri; hubungi operator. Hapus Draft tidak membatalkan publikasi. Tidak ada akun atau pemulihan token lintas perangkat pada versi ini.
- CSRF dan limiter aktif. Publikasi maksimal 10 request/IP/hari dan berbagi limiter builder 3/menit, 20/jam per sesi/IP. Batas ini berlaku pada pembuatan maupun pembaruan; tampilan error tidak menyatakan sukses jika gagal. Perlu penilaian kapasitas, moderasi, retensi, dan dukungan sebelum ditawarkan sebagai layanan berskala besar. Tidak ada janji hosting tanpa batas atau selamanya.

## Bantuan

Widget Tanya KlikWeb tersedia di beranda dan builder. Endpoint `/api/chat` menjawab dari fakta produk yang ditulis di aplikasi, tanpa model percakapan umum; pertanyaan lain diarahkan kembali. Semua pesan dirender sebagai teks. Tombol WhatsApp memakai nomor resmi di SiteSetting dengan fallback yang sudah ada. Harga jasa khusus tetap konsultasi, bukan tarif rekaan.

## Deployment Hostinger

Pembacaan MD dan generasi memakai timeout server maksimal 60 detik serta batas browser 75 detik. Pada hosting yang masih menetapkan `WEBSITE_BUILDER_TIMEOUT=25`, ubah nilainya menjadi 60 dan bersihkan cache konfigurasi. Ini memberi waktu lebih untuk keluaran terstruktur; koneksi/model yang benar pada pesan pendek belum membuktikan dokumen panjang selesai dalam batas waktu.

Build CSS/JS dilacak Git. Tidak ada dependency atau migrasi baru pada perubahan ini. Update kode dan build bersama-sama, lalu bersihkan cache Laravel. Direktori storage/framework serta storage/app harus dapat ditulis oleh PHP. Backup `storage/app/klikweb-sites` bersama database dan environment; Git tidak menyimpan publikasi pengguna. Jika memakai beberapa server, storage perlu dibagikan.

Untuk repo hosting yang sedang detached HEAD:

```sh
cd ~/domains/klikweb.blog/public_html
git fetch origin
git merge --ff-only origin/main
php artisan optimize:clear
```

Jika Git menolak karena file lokal bertabrakan, berhenti dan periksa output; jangan reset atau hapus upload. Setelah pembaruan, cek `/buat-website`, kirim brief uji, terbitkan, buka link dari browser lain, lalu batalkan publikasi uji. Key AI lokal tidak ikut push. Tanpa key di hosting, mode panduan/template tetap tersedia.

Pemeriksaan alur langsung: 48 tes PHP, 21 tes JavaScript, dan pemeriksaan Chrome desktop/HP lolos. Kedua file MD pengguna (Laras dan Rona) menghasilkan preview langsung tanpa request AI. Publikasi tanpa nomor, pembukaan melalui browser pengunjung, pembaruan URL yang sama, serta pembatalan sudah diperiksa secara lokal. Jalur cerita bebas diperiksa dengan respons AI simulasi satu request; tidak diklaim sebagai pengujian provider live untuk dokumen pengguna.
