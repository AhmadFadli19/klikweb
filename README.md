# KlikWeb

Website jasa KlikWeb dan fitur **Buat Website**: brief usaha → draft AI atau template → preview → edit → ekspor HTML mandiri. Stack: Laravel, Blade, Alpine.js, Tailwind CSS, Vite.

Implementasi ini berjalan lokal. Hosting website pengguna dan publikasi produksi belum termasuk. Generasi AI memerlukan konfigurasi server; template dapat digunakan tanpa key.

- [Cara pakai dan arsitektur](docs/klikweb-builder.md)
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
