# Builder percakapan dan publikasi gratis

Versi ini mengganti formulir awal dengan satu kolom cerita. Teks manual dan lampiran Markdown/teks memakai pembaca brief yang sama. Pengguna meninjau ekstraksi sebelum menerapkannya. Informasi wajib yang belum lengkap ditanyakan satu per satu. Tanpa AI, teks singkat menjadi deskripsi yang dikonfirmasi; nama, item, dan kontak ditanyakan tanpa menebak. Formulir lengkap tersedia lewat Edit detail.

Dikte menggunakan SpeechRecognition/webkitSpeechRecognition jika browser mendukung. Bahasa Indonesia, hasil sementara tampil sebagai teks, berhenti saat dikirim/dihapus atau halaman dilepas. Tidak ada kirim otomatis. Mikrofon dan koneksi/dukungan browser memengaruhi ketersediaan; input teks dan MD tetap bisa dipakai. Browser dapat memakai layanan pengenalan suara eksternal. Rekaman tidak diunggah ke server KlikWeb. Izin nyata dan akurasi suara perlu diperiksa di perangkat pengguna; tes otomatis memakai simulasi callback.

## Publikasi

- POST `/api/published-sites`: menerima brief dan teks draft terstruktur, bukan HTML atau kode arbitrer. Validasi brief sama dengan generator, copy divalidasi ulang. Dibutuhkan detail valid termasuk WhatsApp.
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
