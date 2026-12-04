# KlikWeb

Website jasa KlikWeb dan fitur **Buat Website**: cerita usaha/MD/dikte → tinjau informasi → draft AI atau template → preview → edit detail → ekspor HTML atau publikasi gratis `/s/kode-unik`. Stack: Laravel, Blade, Alpine.js, Tailwind CSS, Vite.

Publikasi menyimpan data website di storage privat server dan menyediakan tautan publik. Domain sendiri belum otomatis. Generasi AI memerlukan konfigurasi server; alur panduan dan template dapat digunakan tanpa key. Penerapan kode di hosting tetap memerlukan pembaruan release.

- [Cara pakai dan arsitektur](docs/klikweb-builder.md)
- [Builder percakapan, dikte, bantuan KlikWeb, dan publikasi gratis](docs/klikweb-conversation-publishing.md)
- [Nama langsung, tema Terang/Gelap, dan impor Markdown/PRD](docs/klikweb-import.md)
- [Google AI: hasil pemeriksaan Argon/Carbon dan auth](docs/klikweb-google.md)
- [Sumopod: dua model dan hasil pengujian live](docs/klikweb-sumopod.md)
- [Instalasi, pembaruan konten, konfigurasi AI, dan rollback](docs/klikweb-deployment.md)
- [Hasil pengujian](docs/klikweb-testing.md)
- [Bahan demo dan lembar uji pengguna](docs/garudaspark-pitch.md)

Mulai dari panduan deployment untuk menyiapkan `.env` dan database lokal. Jangan menjalankan seeder contoh utama untuk memperbarui portofolio. Gunakan `php artisan klikweb:refresh-content` untuk pratinjau dan `--apply` untuk menerapkan dengan backup.

```sh
php artisan test
npm test
npm run build
```

Browser tests ada di `tests/browser/builder.mjs`; instalasi Playwright sementara dan perintahnya dijelaskan dalam catatan pengujian.
